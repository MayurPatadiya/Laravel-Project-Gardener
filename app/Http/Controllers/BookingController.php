<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Display the Booking Admin Page (The Blade File)
     */
    public function index()
    {
        // This matches: resources/views/admin/bookings.blade.php
        return view('admin.bookings'); 
    }
    public function store(Request $request)
    {
        // 1. Validate Data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'service' => 'required|string',
            'address' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
            'total_price' => 'required|numeric',
            'payment_method' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Create Booking
        try {
            $booking = Booking::create([
                'email' => $request->email,
                'account_type' => $request->account_type,
                'service_type' => $request->service,
                'address' => $request->address,
                'booking_date' => $request->date,
                'time_slot' => $request->time,
                'addons' => $request->addons ?? [], // Handle empty addons
                'total_price' => $request->total_price,
                'payment_method' => $request->payment_method,
                'status' => 'confirmed' // Or pending depending on payment logic
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking confirmed successfully!',
                'booking_id' => $booking->id
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    }
        public function getBookings(Request $request)
    {
        try {
            $query = Booking::query();
            
            // Search filter
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('email', 'like', "%{$search}%")
                      ->orWhere('service_type', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            }
            
            // Status filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }
            
            // Service type filter
            if ($request->has('service') && $request->service !== 'all') {
                $query->where('service_type', $request->service);
            }
            
            // Sorting
            if ($request->has('sort')) {
                switch ($request->sort) {
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'price_high':
                        $query->orderBy('total_price', 'desc');
                        break;
                    case 'price_low':
                        $query->orderBy('total_price', 'asc');
                        break;
                    default: // newest
                        $query->orderBy('created_at', 'desc');
                        break;
                }
            } else {
                $query->orderBy('created_at', 'desc');
            }
            
            $bookings = $query->get();
            
            return response()->json([
                'success' => true,
                'bookings' => $bookings,
                'total' => $bookings->count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load bookings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show a single booking
     */
    public function show($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'booking' => $booking
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }
    }

    /**
     * Accept a booking
     */
    public function accept($id) 
    {
        try {
            $booking = Booking::findOrFail($id);
            
            // Check if booking can be accepted
            if ($booking->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending bookings can be accepted'
                ], 422);
            }
            
            $booking->update([
                'status' => 'confirmed',
                'updated_at' => now()
            ]);
            
            // Here you can add notification logic (email, SMS, etc.)
            
            return response()->json([
                'success' => true,
                'message' => 'Booking accepted successfully',
                'booking' => $booking
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to accept booking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a booking
     */
    public function destroy($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Booking deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete booking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export bookings
     */
    public function export(Request $request)
    {
        // This would typically generate a CSV or Excel file
        // For now, we'll just return a JSON response
        $bookings = Booking::all();
        
        return response()->json([
            'success' => true,
            'message' => 'Export functionality would be implemented here',
            'data' => $bookings
        ]);
    }
}