<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Claim;
use App\Models\Message;

/**
 * End-to-end smoke test against the real Supabase Postgres database.
 *
 * Gated: skipped unless RUN_SUPABASE_SMOKE=1 (set by phpunit.supabase.xml),
 * so normal `composer test` (phpunit.xml -> sqlite) never touches Supabase.
 *
 * Run it with:
 *   php artisan test -c phpunit.supabase.xml --filter SupabaseSmokeTest
 *
 * The test drives the real HTTP stack (routes -> controllers -> Eloquent ->
 * Supabase) through a full user/admin claim lifecycle, then cleans up the
 * rows it created.
 */
class SupabaseSmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (getenv('RUN_SUPABASE_SMOKE') !== '1') {
            $this->markTestSkipped('Set RUN_SUPABASE_SMOKE=1 to run the Supabase smoke test.');
        }
    }

    public function test_full_user_and_admin_flow_on_supabase(): void
    {
        // --- Baseline -----------------------------------------------------------
        $this->assertSame('pgsql', DB::connection()->getDriverName(),
            'Smoke test must run on the pgsql (Supabase) connection.');
        $baselineItems = Item::count();

        $admin = User::where('Username', 'admin')->firstOrFail();
        $user  = User::where('Username', 'testuser')->firstOrFail();
        $this->assertSame('USR0000001', $admin->UserID);
        $this->assertSame('USR0000002', $user->UserID);

        // --- Admin login through the real POST /login ----------------------------
        $this->get('/login');
        $token = csrf_token();

        $this->post('/login', [
            'Username' => 'admin',
            'Password' => 'password123',
            '_token'   => $token,
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/Dashboard'));
        $this->get(route('admin.users'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/Users'));
        $this->get(route('admin.items'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/Items'));
        $this->get(route('admin.claims'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/Claims'));
        // String primary-key lookup over HTTP (exercises the $keyType fix)
        $this->get(route('admin.users.show', ['id' => $admin->UserID]))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/UserDetails'));

        // --- User login through the real POST /login -----------------------------
        $this->post('/login', [
            'Username' => 'testuser',
            'Password' => 'password123',
            '_token'   => $token,
        ])->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('user.dashboard'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('User/Dashboard'));
        $this->get(route('user.inbox'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('User/Inbox'));
        $this->get(route('user.claims'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('User/Claims'));

        // --- User reports a found item (INSERT into itemswgt) --------------------
        $unique = 'SmokeTest-' . uniqid();
        $this->post(route('user.list.submit'), [
            'item_type'     => 'Lost Item',
            'item_name'     => $unique,
            'area_found'    => 'Main Library',
            'date_found'    => now()->toDateString(),
            'description'   => 'Supabase smoke test item.',
            'item_category' => 'Electronics',
            '_token'        => $token,
        ])->assertRedirect();

        $item = Item::where('ItemName', $unique)->firstOrFail();
        $this->assertSame('USR0000002', $item->FounderUserID);
        $this->assertSame('Unclaimed', $item->Status);

        // --- User submits a claim (INSERT into claimwgt) -------------------------
        $this->post(route('user.claims.submit', ['id' => $item->ItemID]), [
            'message' => 'This is mine, smoke test claim.',
            '_token'  => $token,
        ])->assertRedirect(route('user.dashboard'));

        $claim = Claim::where('ItemID', $item->ItemID)->firstOrFail();
        $this->assertSame('New', $claim->ClaimStatus);
        $this->assertSame('USR0000002', $claim->UserID);

        // --- Admin works the claim lifecycle --------------------------------------
        $this->actingAs($admin);

        $this->get(route('admin.claims.show', ['id' => $claim->ClaimID]))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Admin/ClaimDetails'));

        $this->put(route('admin.claims.updateStatusInProcess', ['id' => $claim->ClaimID]),
            ['_token' => $token])->assertRedirect();
        $claim->refresh();
        $this->assertSame('In Process', $claim->ClaimStatus);

        $this->put(route('admin.claims.updateStatusClaimed', ['id' => $claim->ClaimID]),
            ['_token' => $token])->assertRedirect();
        $claim->refresh();
        $item->refresh();
        $this->assertSame('Claimed', $claim->ClaimStatus);
        $this->assertSame('Claimed', $item->Status);

        // Each status transition wrote a notification (INSERT into messageswgt)
        $this->assertSame(2, Message::where('ClaimID', $claim->ClaimID)
            ->where('ReceiverUserID', 'USR0000002')->count());

        // --- Claimer sees the notifications ---------------------------------------
        $this->actingAs($user);
        $this->get(route('user.inbox'))->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('User/Inbox')->has('messages', 2));

        // --- Cleanup: deleting the item cascades claims + messages ----------------
        $item->delete();
        $this->assertSame($baselineItems, Item::count());
        $this->assertSame(0, Claim::where('ItemID', $item->ItemID)->count());
        $this->assertSame(0, Message::where('ClaimID', $claim->ClaimID)->count());
    }
}
