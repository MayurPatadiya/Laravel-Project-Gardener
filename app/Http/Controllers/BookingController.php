<?php
// app/Http/Controllers/BookingController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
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
    
   /**
     * Stores a booking (Used ONLY for Cash on Delivery / 'other' payment types)
     * Razorpay flow uses PaymentController::createOrder
     */
   public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'service' => 'required|string',
                'addons' => 'sometimes|array',
                'address' => 'required|string',
                'date' => 'required|date',
                'time' => 'required|string',
                'email' => 'required|email',
                'account_type' => 'required|string|in:guest,registered',
                'total_price' => 'required|numeric|min:1',
                'payment_method' => 'required|string|in:razorpay,other'
            ]);

            // For non-Razorpay payments (Cash on Delivery)
            if ($validated['payment_method'] === 'other') {
                $booking = Booking::create([
                    'email' => $validated['email'],
                    'account_type' => $validated['account_type'],
                    'service_type' => $validated['service'],
                    'address' => $validated['address'],
                    'booking_date' => $validated['date'],
                    'time_slot' => $validated['time'],
                    'addons' => $validated['addons'] ?? [],
                    'total_price' => $validated['total_price'],
                    'payment_method' => $validated['payment_method'],
                    'status' => 'confirmed' // Set to confirmed for COD
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Booking created successfully (COD)',
                    'booking_id' => $booking->id
                ]);
            }
            
            // If payment_method is 'razorpay', this should redirect to the payment flow,
            // but the frontend is designed to call PaymentController::createOrder directly.
            // This case should ideally not be hit in the new flow, but we keep a fail-safe return.
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid payment flow. Use /create-razorpay-order for Razorpay.',
            ], 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
             return response()->json([
                'status' => 'error',
                'message' => 'Validation Failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Booking creation failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create booking: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // ... (rest of the functions: getBookings, show, accept, destroy, export remain the same)
    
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