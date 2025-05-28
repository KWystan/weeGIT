<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Item;
use App\Models\Claim;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $registeredUsersCount = User::count();                                                         // Count the number of registered users
        $listedItemsCount = Item::count();                                                             // Count the number of listed items
        $totalClaimsCount = Claim::count();                                                            // Count the total number of claims
        $newClaimsCount = Claim::where('ClaimStatus', 'New')->count();                                 // Count the number of new claims
        $inProcessClaimsCount = Claim::where('ClaimStatus', 'In Process')->count();                    // Count the number of in-process claims
        $claimedItemsCount = Claim::where('ClaimStatus', 'Claimed')->count();                          // Count the number of claimed items
    
        $rejectedClaimsCount = Claim::where('ClaimStatus', 'Rejected')->count();                       // Count the number of rejected claims
        return view('admin.sections.dashboard', compact(                                               // Pass the counts to the view
            'registeredUsersCount',
            'listedItemsCount',
            'totalClaimsCount',
            'newClaimsCount',
            'inProcessClaimsCount',
            'claimedItemsCount',
            'rejectedClaimsCount'
        ));
    }

    public function FetchAllUsers()
    {
        $users = User::all();
        return view('admin.sections.registered_users ', compact('users'));
    }

    public function showUserDetails($id)
    {
        $user = User::findOrFail($id);                                                                  // Fetch the user by its ID
        $claims = Claim::where('UserID', $id)->with('item')->get();                                     // Fetch all claims made by the user
        return view('admin.sections.user_details', compact('user', 'claims'));                          // Pass the data to the view
    }

    public function deleteUser(User $user)
    {        
        $user->delete();                                                        
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');         // Redirect back with success message
    }

    
    public function toggleUserType($id)
    {
        $user = User::findOrFail($id);

        // Toggle between 'admin' and 'user'
        $user->UserType = $user->UserType === 'admin' ? 'user' : 'admin';
        $user->save();

        // If the toggled user is the currently logged-in user, set a session flag
        if (auth()->check() && auth()->user()->UserID === $user->UserID) {
            session()->put('user_type_changed', true);
        }

        return redirect()->back()->with('success', 'User type updated successfully!');
    }

    //======================================Items==================================================================================================================
    public function FetchAllItems()
    {
        $items = Item::all();
        return view('admin.sections.listed_items', compact('items'));
    }

    public function deleteItem(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.items')->with('success', 'Item deleted successfully.');
    }

    public function showItem($id)
    {
        $item = Item::findOrFail($id); // Fetch the item by its ID or fail with a 404 error
    
        // Attempt to find the user using the stored Username in the item record
        $user = null;
        if ($item->FounderUserID) {
            $user = User::where('UserID', $item->FounderUserID)->first(); // May return null if not found
        }
    
        return view('admin.sections.item_details', compact('item', 'user'));
    }
    
    public function showItemClaims($id)
    {
        $item = Item::findOrFail($id);                                                                   // Fetch the item by its ID or fail with a 404 error if not found
        $claims = Claim::where('ItemID', $id)->with('user')->get();                                      // Fetch all claims associated with the specific item
        return view('admin.sections.claims', compact('item', 'claims'));                                 // Pass the item and its claims to the view 
    }
    
    //======================================Claims==================================================================================================================
    public function FetchAllClaims()
    {
        $claims = Claim::with(['item', 'user'])->get();                                                    // Eager load item and user relationships
        return view('admin.sections.claims', compact('claims'));
    }

    public function showClaim($id)
    {
        $claim = Claim::findOrFail($id);                                                                   // Fetch the claim by its ID or fail with a 404 error if not found
        $item = $claim->item;                                                                              // Fetch the associated item using the relationship
        $user = $claim->user;                                                                              // Fetch the associated user using the relationship
        return view('admin.sections.claim_details', compact('claim', 'item', 'user'));                     // Pass the claim, item, and user to the view
    }

    public function showNewClaims()
    {
        $claims = Claim::where('ClaimStatus', 'New')->get(); 
        return view('admin.sections.claims', compact('claims'));                                           // Pass the new claims to the view
    }

    public function showInProcessClaims()
    {
        $claims = Claim::where('ClaimStatus', 'In Process')->get(); 
        return view('admin.sections.claims', compact('claims'));                                           // Pass the new claims to the view
    }

    public function showClaimedClaims()
    {
        $claims = Claim::where('ClaimStatus', 'Claimed')->get();
        return view('admin.sections.claims', compact('claims'));                                           // Pass the new claims to the view
    }

    public function showRejectedClaims()
    {
        $claims = Claim::where('ClaimStatus', 'Rejected')->get(); 
        return view('admin.sections.claims', compact('claims'));                                           // Pass the new claims to the view
    }

    public function updateStatusInProcess($id)
    {
        $claim = Claim::findOrFail($id);                                                                   // Find the claim by its ID
        $claim->ClaimStatus = 'In Process';                                                                // Update the status to "In Process"
        $claim->save();          
        
        Message::create([
            'MessageID' => $this->generateCustomID('MSG', \App\Models\Message::class, 'MessageID'),
            'UserID' => auth()->user()->UserID,
            'ReceiverUserID' => $claim->UserID,
            'MessageContent' => "Your claim for item {$claim->item->ItemName} is now being processed.",
            'TimeStamp' => now(),
            'ClaimID' => $claim->ClaimID, 
        ]);
    
        return redirect()->route('admin.claims.show', ['id' => $claim->ClaimID])->with('success', 'Claim status updated to "In Process" successfully.');
    }
    
    public function updateStatusClaimed($id)
    {
        $claim = Claim::findOrFail($id);                                                                    // Find the claim by its ID
        $claim->ClaimStatus = 'Claimed';                                                                    // Update the status to "Claimed"
        $claim->save();    

        $item = $claim->item; // Using Eloquent relationship
        if ($item) {
            $item->Status = 'Claimed'; // Example field update, adjust as needed
            $item->save();
        }
        
        Message::create([
            'MessageID' => $this->generateCustomID('MSG', \App\Models\Message::class, 'MessageID'),
            'UserID' => auth()->user()->UserID,
            'ReceiverUserID' => $claim->UserID,
            'MessageContent' => "Your claim for item {$claim->item->ItemName} has been marked as Claimed. Please visit the admin office if you haven't received it.",
            'TimeStamp' => now(),
            'ClaimID' => $claim->ClaimID, 
        ]);
    
        return redirect()->route('admin.claims.show', ['id' => $claim->ClaimID])->with('success', 'Claim status updated to "Claimed" successfully.');
    }
    
    public function updateStatusRejected($id)
    {
        $claim = Claim::findOrFail($id);                                                                     // Find the claim by its ID
        $claim->ClaimStatus = 'Rejected';                                                                    // Update the status to "Rejected"
        $claim->save();       
        
        Message::create([
            'MessageID' => $this->generateCustomID('MSG', \App\Models\Message::class, 'MessageID'),
            'UserID' => auth()->user()->UserID,
            'ReceiverUserID' => $claim->UserID,
            'MessageContent' => "Unfortunately, your claim for item {$claim->item->ItemName} has been rejected. Please contact support for details.",
            'TimeStamp' => now(),
            'ClaimID' => $claim->ClaimID, 
        ]);
    
        return redirect()->route('admin.claims.show', ['id' => $claim->ClaimID])->with('success', 'Claim status updated to "Rejected" successfully.');
    }
    
    //======================================Reports==================================================================================================================
    public function reports()
    {
        return view('admin.sections.reports');
    }

    public function generateCustomID(string $prefix, $model, string $column)
    {
        // Ensure prefix is uppercase and limited to 3 characters
        $prefix = strtoupper(substr($prefix, 0, 3));
    
        do {
            // Generate 7 random digits
            $randomDigits = '';
            for ($i = 0; $i < 7; $i++) {
                $randomDigits .= random_int(0, 9);
            }
    
            $newID = $prefix . $randomDigits;
    
            // Check if the ID already exists in the specified model column
            $exists = $model::where($column, $newID)->exists();
    
        } while ($exists);
    
        return $newID;
    }
    

    public function submitReport(Request $request)
    {
        // Validate fields
        $request->validate([
            'found_by' => 'required|string',
            'item_type' => 'required|string',
            'item_name' => 'required|string',
            'area_found' => 'string',
            'date_found' => 'date',
            'description' => 'string',
            //'contact_no' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // $newItemID = $this->incrementID(Item::class, 'ItemID', 'ITM');
        $newItemID = $this->generateCustomID('ITM', \App\Models\Item::class, 'ItemID');

        // Cloudinary setup
        $cloudName = 'dfdgeumkz';
        $uploadPreset = 'weegit_images';
    
        // Function to upload via cURL
        function uploadToCloudinary($file, $cloudName, $uploadPreset)
        {
            $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";
    
            $postFields = [
                'file' => new \CURLFile($file->getRealPath()),
                'upload_preset' => $uploadPreset,
            ];
    
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postFields,
            ]);
    
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                curl_close($ch);
                return null;
            }
    
            curl_close($ch);
            $result = json_decode($response, true);
            return $result['secure_url'] ?? null;
        }
    
        $images = $request->file('images', []);                                                                  // Upload images (if provided)
        $image1_url = isset($images[0]) ? uploadToCloudinary($images[0], $cloudName, $uploadPreset) : null;
        $image2_url = isset($images[1]) ? uploadToCloudinary($images[1], $cloudName, $uploadPreset) : null;
    
        Item::create([
            'ItemID'     => $newItemID,
            'UserID'     => null,
            'FounderName'=> $request->input('found_by'),
            'ItemName'   => $request->input('item_name'),
            'Description'=> $request->input('description') ?? 'NO DESCRIPTION',
            'Date'       => $request->input('date_found') ?? now()->toDateString(),
            'Location'   => $request->input('area_found') ?? 'West Visayas State University',
            'Status'     => 'Unclaimed',
            'Type'       => $request->input('item_type'),
            'Image1'     => $image1_url,
            'Image2'     => $image2_url,
        ]);
    
        return redirect()->back()->with('success', 'Item successfully reported.');
    }

    public function displayItems()
    {
        $items = Item::where('Status', 'Unclaimed')->get();
        return view('admin.sections.claim_items', compact('items'));                                                           // Return the view for reporting found items
    }

    public function showItemReport($id) {
        $item = Item::findOrFail($id);     
        $founder = User::where('UserID', $item->FounderUserID)->first(); // Fetch the founder user using the stored FounderUserID in the item record
        return view('admin.sections.claim_item_details', compact('item', 'founder'));
    }

    public function reportFound()
    {
        return view('admin.sections.create_found_report');                                                          // Return the view for reporting found items
    }

    public function showClaimReport($id) {
        $item = Item::findOrFail($id); // Fetch the item
        $founder = User::where('UserID', $item->FounderUserID)->first(); // Fetch founder info
        $now = now();
    
        return view('admin.sections.claim_submit_report', compact('item', 'founder', 'now'));
    }
    

    public function submitClaimReport(Request $request, $id) {
    //    $newClaimID = $this->incrementID(Claim::class, 'ClaimID', 'CLM');    
        $newClaimID = $this->generateCustomID('CLM', \App\Models\Claim::class, 'ClaimID');
       $adminUserID = auth()->user()->UserID;

    
        // Create the claim
        Claim::create([
            'ClaimID' => $newClaimID,
            'ItemID' => $id,
            'UserID' => $adminUserID,
            'ClaimDate' => now()->toDateString(),
            'ClaimTimestamp' => now(),
            'ClaimStatus' => 'Claimed',
            'ClaimerName' => $request->input('claimer_name'),
        ]);
    
        // Update item status
        Item::where('ItemID', $id)->update(['Status' => 'Claimed']);
    
        return redirect()->route('admin.claims.show', ['id' => $newClaimID])->with('success', 'Claim submitted successfully.');
    }

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
    
        return redirect()->route('login');
    }
    
    
}

