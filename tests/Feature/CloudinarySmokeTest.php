<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Live Cloudinary smoke tests against the real dzkz6vmtj cloud.
 *
 * Gated: skipped unless RUN_CLOUDINARY_SMOKE=1, so normal `composer test`
 * (phpunit.xml -> sqlite) never hits the Cloudinary API. The end-to-end
 * image-report method additionally requires RUN_SUPABASE_SMOKE=1 (real
 * Supabase) and asserts the pgsql driver.
 *
 * Run it with (Windows PowerShell):
 *   $env:RUN_CLOUDINARY_SMOKE='1'; php artisan test -c phpunit.supabase.xml -filter CloudinarySmokeTest
 */
class CloudinarySmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (getenv('RUN_CLOUDINARY_SMOKE') !== '1') {
            $this->markTestSkipped('Set RUN_CLOUDINARY_SMOKE=1 to run the Cloudinary smoke test.');
        }
    }

    /** A real, valid 1x1 PNG wrapped as an UploadedFile (no GD extension needed). */
    private function tinyPng(string $name = 'image.png'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'cldpng');
        file_put_contents($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        ));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    public function test_live_upload_returns_secure_url_and_destroy_cleans_up(): void
    {
        $service = app(CloudinaryService::class);
        $file = $this->tinyPng();

        $result = $service->uploadResult($file->getRealPath());
        $this->assertNotNull($result, 'Live upload to Cloudinary failed.');
        $this->assertStringContainsString('https://res.cloudinary.com/dzkz6vmtj/', $result['secure_url']);

        $publicId = $result['public_id'];
        $this->assertNotEmpty($publicId);
        $service->destroy($publicId);

        @unlink($file->getRealPath());
    }

    public function test_report_with_image_persists_cloudinary_url_then_cleans_up(): void
    {
        if (getenv('RUN_SUPABASE_SMOKE') !== '1') {
            $this->markTestSkipped('Set RUN_SUPABASE_SMOKE=1 for the end-to-end image report test.');
        }

        $this->assertSame('pgsql', DB::connection()->getDriverName(),
            'End-to-end image test must run on the pgsql (Supabase) connection.');

        $user = User::where('Username', 'testuser')->firstOrFail();
        $this->actingAs($user);

        $this->get('/login');
        $token = csrf_token();

        $unique = 'CloudinarySmoke-'.uniqid();
        $images = [$this->tinyPng('image1.png'), $this->tinyPng('image2.png')];

        try {
            $this->post(route('user.list.submit'), [
                'item_type' => 'Lost Item',
                'item_name' => $unique,
                'area_found' => 'Main Library',
                'date_found' => now()->toDateString(),
                'description' => 'Cloudinary e2e image test.',
                'item_category' => 'Electronics',
                'images' => $images,
                '_token' => $token,
            ])->assertRedirect();

            $item = Item::where('ItemName', $unique)->firstOrFail();
            $this->assertStringStartsWith('https://res.cloudinary.com/dzkz6vmtj/', (string) $item->Image1);
            $this->assertStringStartsWith('https://res.cloudinary.com/dzkz6vmtj/', (string) $item->Image2);

            $service = app(CloudinaryService::class);
            $service->destroy($service->publicIdFromUrl((string) $item->Image1) ?? '');
            $service->destroy($service->publicIdFromUrl((string) $item->Image2) ?? '');
            $item->delete();
        } finally {
            foreach ($images as $image) {
                @unlink($image->getRealPath());
            }
        }
    }
}
