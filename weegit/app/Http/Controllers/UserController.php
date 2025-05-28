<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Item;
use App\Models\Claim;   
use App\Models\Message;   
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{   
    public function dashboard()
    {
        $items = Item::where('Status', 'Unclaimed')->get();
        return view('user.sections.dashboard', compact('items'));
    }

    public function inbox()
    {
        $loggedInUsername = auth()->user()->UserID;
        $user = User::where('UserID', $loggedInUsername)->first();
    
        $messages = Message::where('ReceiverUserID', $user->UserID)
                           ->orderBy('TimeStamp', 'desc')
                           ->get();
    
        return view('user.sections.inbox', compact('messages'));
    }

    public function claims()
    {
        $loggedInUser = auth()->user()->UserID; // logged in username
    
        $claims = Claim::where('UserID', $loggedInUser)->get();
        $items = Item::whereIn('ItemID', $claims->pluck('ItemID'))->get();
    
        return view('user.sections.claims', compact('claims', 'items'));
    }
    
    public function showItemDisplay($id)
    {

        $item = Item::findOrFail($id);
        $itemID = $item->ItemID;

        return view('user.sections.specific_display', compact('item'));
    }

    public function submitClaim(Request $request, $id)
    {
        $loggeduser = auth()->user()->UserID;
        $user = User::where('UserID', $loggeduser)->first();
                                                             

        $item = Item::findOrFail($id);
        $itemID = $item->ItemID;


        $newClaimID = $this->incrementID(Claim::class, 'ClaimID');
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

        return view('user.sections.specific_display', compact('item'));
        
    }

    public function reports()
    {
        return view('user.sections.listItems');                                                             // Pass items to the view
    }

    public function incrementID($model, $column)
    {
        $lastRecord = $model::orderBy($column, 'desc')->first();                                            // Get the last record based on the column
        if ($lastRecord) {
            $lastID = $lastRecord->$column;
            preg_match('/^[A-Za-z\-]+/', $lastID, $matches);                                                // Match the prefix (letters and dashes)
            $prefix = $matches[0] ?? '';                                                                    // Default to an empty string if no prefix is found
            $lastNumber = (int) substr($lastID, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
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
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $newItemID = $this->incrementID(Item::class, 'ItemID');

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

    public function showClaimDetails($id)
    {
        $claim = Claim::findOrFail($id);                                                                   // Fetch the claim by its ID or fail with a 404 error if not found
        $item = $claim->item;                                                                              // Fetch the associated item using the relationship
        $user = $claim->user;                                                                              // Fetch the associated user using the relationship
        return view('user.sections.claim_details', compact('claim', 'item', 'user'));                     // Pass the claim, item, and user to the view
    }

    public function logout()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
    
        return redirect()->route('login');
    }
    
}









