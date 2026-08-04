<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Item;
use App\Models\Claim;   
use App\Models\Message;   
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = $request->input('search');

        $items = Item::where('Status', 'Unclaimed')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ItemName', 'LIKE', "%{$search}%")
                      ->orWhere('Location', 'LIKE', "%{$search}%");
                });
            })
            ->get();

        return Inertia::render('User/Dashboard', [
            'items' => $items,
            'filters' => ['search' => $search],
        ]);
    }

    public function inbox()
    {
        $loggedInUsername = auth()->user()->UserID;
        $user = User::where('UserID', $loggedInUsername)->first();
    
        $messages = Message::where('ReceiverUserID', $user->UserID)
                           ->orderBy('TimeStamp', 'desc')
                           ->get();
    
        return Inertia::render('User/Inbox', compact('messages'));
    }

    public function claims()
    {
        $loggedInUser = auth()->user()->UserID; // logged in username
    
        $claims = Claim::where('UserID', $loggedInUser)->get();
        $items = Item::whereIn('ItemID', $claims->pluck('ItemID'))->get();
    
        return Inertia::render('User/Claims', compact('claims', 'items'));
    }
    
    public function showItemDisplay($id)
    {

        $item = Item::findOrFail($id);

        return Inertia::render('User/SpecificDisplay', compact('item'));
    }

    public function submitClaim(Request $request, $id)
    {
        $loggeduser = auth()->user()->UserID;
        $user = User::where('UserID', $loggeduser)->first();
                                                             

        $item = Item::findOrFail($id);
        $itemID = $item->ItemID;


        $newClaimID = $this->generateCustomID('CLM', \App\Models\Claim::class, 'ClaimID');
        $claimDate = now()->toDateString();

        Claim::create([
            'ClaimID' => $newClaimID,
            'ItemID' => $id,
            'UserID' => $user->UserID,
            'ClaimDate' => $claimDate,
            'ClaimTimestamp' => now(),
            'ClaimStatus' => 'New',
            'ClaimerName' => $user->FirstName . ' ' . $user->LastName,
            'Message' =>  $request->input('message'),
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Claim submitted successfully!');
        
    }

    public function reports()
    {
        return Inertia::render('User/ListItems');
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
            'item_type'    => 'required|string|max:100',
            'item_name'    => 'required|string|max:255',
            'area_found'   => 'nullable|string|max:255',
            'date_found'   => 'nullable|date',
            'description'  => 'nullable|string|max:1000',
            'item_category'=> 'nullable|string|max:100',
            'images.*'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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
            'FounderUserID'=> auth()->user()->UserID,
            'FounderName'=> auth()->user()->FirstName . ' ' . auth()->user()->LastName,
            'ItemName'   => $request->input('item_name'),
            'Description'=> $request->input('description') ?? 'NO DESCRIPTION',
            'Category' => $request->input('item_category'),
            'Date'       => $request->input('date_found') ?? now()->toDateString(),
            'Location'   => $request->input('area_found') ?? 'West Visayas State University',
            'Status'     => 'Unclaimed',
            'Type'       => $request->input('item_type'),
            'Image1'     => $image1_url,
            'Image2'     => $image2_url,
        ]);
    
        return redirect()->back()->with('success', 'Item successfully reported.');
    }

    public function showClaimDetails($id)
    {
        $claim = Claim::findOrFail($id);                                                                   // Fetch the claim by its ID or fail with a 404 error if not found
        $item = $claim->item;                                                                              // Fetch the associated item using the relationship
        $user = $claim->user;                                                                              // Fetch the associated user using the relationship
        return Inertia::render('User/ClaimDetails', compact('claim', 'item', 'user'));                     // Pass the claim, item, and user to the view
    }

    public function deleteClaim($id)
    {
        $claim = Claim::findOrFail($id);

        $claim->delete();

        return redirect()->route('user.claims')->with('success', 'Claim deleted successfully!');
    }

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
    
        return redirect()->route('login');
    }
    


}









