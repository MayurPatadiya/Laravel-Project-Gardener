<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gardener;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GardenerController extends Controller
{
    // ... [Keep your existing profile, showDocument, create, register methods exactly as they are] ...
     public function create()
    {
        return view('auth.register');
    }
     public function register(Request $request)
   {
       // 1. Manual Validator to handle JSON response gracefully
       $validator = Validator::make($request->all(), [
           'name' => 'required|string|max:255',
           'email' => 'required|string|email|max:255|unique:users',
           'password' => 'required|string|confirmed|min:8',
           'phone' => 'required|string|max:20',
           'bio' => 'nullable|string',
           'experience' => 'required|string',
           'hourly_rate' => 'nullable|numeric',
           'skills' => 'nullable|array',
           'portfolio.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Added portfolio validation
           'kyc_id' => 'required|file|mimes:pdf,jpg,png|max:5120', // Increased to 5MB
           'kyc_address' => 'required|file|mimes:pdf,jpg,png|max:5120',
       ]);

       if ($validator->fails()) {
           return response()->json([
               'status' => 'error',
               'message' => 'Validation failed',
               'errors' => $validator->errors()
           ], 422);
       }

       DB::beginTransaction();

       try {
           // 2. Create User
           $user = User::create([
               'name' => $request->name,
               'email' => $request->email,
               'password' => Hash::make($request->password),
               'role' => 'gardener',
           ]);

           // 3. Handle File Uploads
           $kycIdPath = $request->hasFile('kyc_id') 
               ? $request->file('kyc_id')->store('kyc_documents', 'local') 
               : null;

           $kycAddressPath = $request->hasFile('kyc_address') 
               ? $request->file('kyc_address')->store('kyc_documents', 'local') 
               : null;

           // Handle Portfolio (Multiple files) logic if you have a table for it, 
           // or store as JSON in gardener table. Assuming JSON for this example.
           $portfolioPaths = [];
           if ($request->hasFile('portfolio')) {
               foreach ($request->file('portfolio') as $file) {
                   $portfolioPaths[] = $file->store('portfolios', 'public');
               }
           }

           // 4. Create Gardener Profile
           Gardener::create([
               'user_id' => $user->id,
               'bio' => $request->bio,
               'experience_level' => $request->experience,
               'hourly_rate' => $request->hourly_rate,
               'skills' => json_encode($request->skills), // Store array as JSON
               'kyc_id_path' => $kycIdPath,
               'kyc_address_path' => $kycAddressPath,
               'status' => 'pending',
           ]);

           DB::commit();

           // 5. Return JSON Success
           return response()->json([
               'status' => 'success',
               'message' => 'Application submitted successfully! We will review your profile shortly.',
               'redirect_url' => route('login')
           ], 200);

       } catch (\Exception $e) {
           DB::rollBack();
           return response()->json([
               'status' => 'error',
               'message' => 'Server Error: ' . $e->getMessage()
           ], 500);
       }
   }

    /**
     * API: Fetch all gardeners for Admin Dashboard
     */
    public function getGardeners(Request $request)
    {
        try {
            // Join Gardeners with Users to get names and emails
            $query = Gardener::with('user');

            // Search Filter
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Status Filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            $gardeners = $query->latest()->get();

            // Format data for the Blade View
            $formattedData = $gardeners->map(function ($g) {
                return [
                    'id' => $g->id,
                    'name' => $g->user->name ?? 'Unknown',
                    'email' => $g->user->email ?? 'No Email',
                    'loc' => 'Location N/A', // Add a location column to your DB if needed
                    'rating' => $g->rating ?? 0, // Assuming you have a rating column
                    'jobs' => 0, // You can count completed bookings here later
                    'status' => $g->status, // active, pending, inactive
                    'avatar' => strtoupper(substr($g->user->name ?? 'U', 0, 2)),
                    'spec' => $this->getPrimarySkill($g->skills),
                    'rate' => $g->hourly_rate,
                    'exp' => $g->experience_level
                ];
            });

            return response()->json($formattedData);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * API: Approve a Gardener
     */
    public function approve($id)
    {
        try {
            $gardener = Gardener::findOrFail($id);
            $gardener->status = 'active';
            $gardener->save();

            return response()->json(['success' => true, 'message' => 'Gardener approved successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error approving gardener'], 500);
        }
    }

    /**
     * API: Reject/Delete a Gardener
     */
    public function destroy($id)
    {
        try {
            $gardener = Gardener::findOrFail($id);
            // Optional: Delete the associated user account too?
            // $gardener->user->delete(); 
            $gardener->delete();

            return response()->json(['success' => true, 'message' => 'Gardener removed successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error removing gardener'], 500);
        }
    }

    // Helper to parse skills JSON
    private function getPrimarySkill($skillsJson)
    {
        if (!$skillsJson) return 'General';
        $skills = json_decode($skillsJson, true);
        return is_array($skills) && count($skills) > 0 ? $skills[0] : 'General';
    }
public function show($id)
{
    try {
        $gardener = Gardener::with('user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $gardener->id,
                'name' => $gardener->user->name,
                'email' => $gardener->user->email,
                'bio' => $gardener->bio,
                'experience_level' => $gardener->experience_level,
                'hourly_rate' => $gardener->hourly_rate,
                'skills' => $gardener->skills,
                'status' => $gardener->status,
                
                // Return full URLs for images
                'kyc_id_url' => $gardener->kyc_id_path ? Storage::url($gardener->kyc_id_path) : null,
                'kyc_address_url' => $gardener->kyc_address_path ? Storage::url($gardener->kyc_address_path) : null,
                
                // Keep the boolean checks
                'has_kyc_id' => !empty($gardener->kyc_id_path),
                'has_kyc_address' => !empty($gardener->kyc_address_path),
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Not found'], 404);
    }
}
public function showKycId($id)
{
    try {
        $gardener = Gardener::findOrFail($id);
        
        if (empty($gardener->kyc_id_path)) {
            abort(404);
        }

        return response()->file(storage_path('app/' . $gardener->kyc_id_path));
    } catch (\Exception $e) {
        abort(404);
    }
}

public function showKycAddress($id)
{
    try {
        $gardener = Gardener::findOrFail($id);
        
        if (empty($gardener->kyc_address_path)) {
            abort(404);
        }

        return response()->file(storage_path('app/' . $gardener->kyc_address_path));
    } catch (\Exception $e) {
        abort(404);
    }
}
 public function profile()
    {
        $user = Auth::user();
        
        // Eager load the gardener profile associated with this user
        // Assuming User model has: public function gardener() { return $this->hasOne(Gardener::class); }
        $gardener = $user->gardener; 

        // If manual query is needed instead of relationship:
        // $gardener = Gardener::where('user_id', $user->id)->first();

        return view('gardener.profile', compact('user', 'gardener'));
    }
public function showDocument($type)
{
    $user = Auth::user();
    $gardener = $user->gardener;

    if (!$gardener) {
        abort(404);
    }

    // 1. Identify the database field
    $dbPath = null;
    if ($type === 'kyc_id') {
        $dbPath = $gardener->kyc_id_path;
    } elseif ($type === 'kyc_address') {
        $dbPath = $gardener->kyc_address_path;
    }

    // 2. Check if we have a path from DB
    if (!$dbPath) {
        abort(404, 'Document not found in record');
    }

    // 3. Check if file physically exists in 'local' disk
    if (!Storage::disk('local')->exists($dbPath)) {
        // Debugging: This will kill the app and show you exactly where it looked
        // Remove this dd() line after it works
        // dd("Looking for:", Storage::disk('local')->path($dbPath));
        
        abort(404, 'File does not exist on server');
    }

    // 4. Get the safe absolute path for the response
    $absolutePath = Storage::disk('local')->path($dbPath);

    return response()->file($absolutePath);
}


}