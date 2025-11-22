<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private $razorpayKey;
    private $razorpaySecret;
    private $api;
    private $isConfigured = false;

    public function __construct()
    {
        // Try multiple environment variable names for compatibility
        $this->razorpayKey = env('RAZORPAY_KEY_ID', env('RAZORPAY_KEY'));
        $this->razorpaySecret = env('RAZORPAY_KEY_SECRET', env('RAZORPAY_SECRET'));
        
        // Check if both keys are present and non-empty
        if (!empty($this->razorpayKey) && !empty($this->razorpaySecret)) {
            try {
                $this->api = new Api($this->razorpayKey, $this->razorpaySecret);
                
                // Test the connection by making a simple API call
                $this->api->order->create([
                    'amount' => 100, // 1 INR for test
                    'currency' => 'INR',
                    'payment_capture' => 1,
                    'receipt' => 'test_receipt'
                ]);
                
                $this->isConfigured = true;
                Log::info('Razorpay API configured successfully');
            } catch (\Exception $e) {
                Log::error('Razorpay API initialization failed: ' . $e->getMessage());
                $this->isConfigured = false;
            }
        } else {
            Log::error('Razorpay keys are missing or empty in environment configuration');
            Log::error('RAZORPAY_KEY: ' . ($this->razorpayKey ? 'Set' : 'Not set'));
            Log::error('RAZORPAY_SECRET: ' . ($this->razorpaySecret ? 'Set' : 'Not set'));
        }
    }

    /**
     * Create Razorpay Order
     */
    public function createOrder(Request $request)
    {
        try {
            // Check Razorpay configuration first
            if (!$this->isConfigured || !$this->api) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Payment gateway is not configured properly. Please contact support.'
                ], 500);
            }

            DB::beginTransaction();

            $validated = $request->validate([
                'service' => 'required|string',
                'addons' => 'sometimes|array',
                'address' => 'required|string',
                'date' => 'required|date',
                'time' => 'required|string',
                'email' => 'required|email',
                'account_type' => 'required|string|in:guest,registered',
                'total_price' => 'required|numeric|min:1',
                'payment_method' => 'required|string|in:razorpay,other',
            ]);

            // Create booking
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
                'status' => 'pending_payment'
            ]);

            // Create Razorpay order
            $orderData = [
                'receipt' => 'MB' . $booking->id,
                'amount' => round($validated['total_price'] * 100), // Convert to paise and ensure integer
                'currency' => 'INR',
                'payment_capture' => 1,
                'notes' => [
                    'booking_id' => $booking->id,
                    'service' => $validated['service']
                ]
            ];

            Log::info('Creating Razorpay order with data: ', $orderData);

            $razorpayOrder = $this->api->order->create($orderData);

            // Create payment record
            Payment::create([
                'booking_id' => $booking->id,
                'razorpay_order_id' => $razorpayOrder->id,
                'amount' => $validated['total_price'],
                'currency' => 'INR',
                'status' => 'created',
                'metadata' => $orderData
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'order' => [
                    'id' => $razorpayOrder->id,
                    'amount' => $razorpayOrder->amount,
                    'currency' => $razorpayOrder->currency,
                    'razorpay_key' => $this->razorpayKey,
                    'booking_id' => $booking->id
                ],
            ]);

        } catch (\Razorpay\Api\Errors\Error $e) {
            DB::rollBack();
            Log::error('Razorpay API Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Payment gateway error: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create payment order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify Payment Webhook
     */
    public function verifyPayment(Request $request)
    {
        try {
            $validated = $request->validate([
                'razorpay_payment_id' => 'required|string',
                'razorpay_order_id' => 'required|string',
                'razorpay_signature' => 'required|string',
                'booking_id' => 'required|integer'
            ]);

            if (!$this->isConfigured || !$this->api) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Payment gateway is not configured properly.'
                ], 500);
            }

            $attributes = [
                'razorpay_order_id' => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature' => $validated['razorpay_signature']
            ];

            Log::info('Verifying payment signature: ', $attributes);

            // Verify signature
            $this->api->utility->verifyPaymentSignature($attributes);

            DB::transaction(function () use ($validated) {
                $payment = Payment::where('booking_id', $validated['booking_id'])
                                 ->where('razorpay_order_id', $validated['razorpay_order_id'])
                                 ->firstOrFail();

                $payment->update([
                    'razorpay_payment_id' => $validated['razorpay_payment_id'],
                    'razorpay_signature' => $validated['razorpay_signature'],
                    'status' => 'captured',
                    'payment_date' => now()
                ]);

                $booking = $payment->booking;
                $booking->update([
                    'status' => 'confirmed'
                ]);

                Log::info('Payment verified successfully for booking ID: ' . $validated['booking_id']);
            });

            $booking = Booking::find($validated['booking_id']);

            return response()->json([
                'status' => 'success',
                'message' => 'Payment verified successfully',
                'booking' => [
                    'booking_id' => $booking->id,
                    'service_type' => $booking->service_type,
                    'booking_date' => $booking->booking_date->format('Y-m-d'),
                    'time_slot' => $booking->time_slot,
                    'address' => $booking->address,
                    'total_price' => $booking->total_price
                ]
            ]);

        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            Log::error('Payment signature verification failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Payment verification failed: Invalid signature'
            ], 400);
        } catch (\Exception $e) {
            Log::error('Payment verification failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Payment verification failed: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Create Booking without payment (for other payment methods)
     */
    public function bookAppointment(Request $request)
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
                'payment_method' => 'required|string',
                'name' => 'required|string',
                'phone' => 'required|string'
            ]);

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
                'customer_name' => $validated['name'],
                'customer_phone' => $validated['phone'],
                'status' => 'confirmed'
            ]);

            Log::info('Booking created successfully without payment: ' . $booking->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking created successfully',
                'booking_id' => $booking->id
            ]);

        } catch (\Exception $e) {
            Log::error('Booking creation failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create booking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle Payment Failure
     */
    public function paymentFailed(Request $request)
    {
        try {
            $validated = $request->validate([
                'error' => 'required|array',
                'booking_data' => 'required|array',
                'razorpay_order_id' => 'sometimes|string'
            ]);

            Log::warning('Payment failed: ', $validated['error']);

            // Update booking status if we have the order ID
            if (isset($validated['razorpay_order_id'])) {
                $payment = Payment::where('razorpay_order_id', $validated['razorpay_order_id'])->first();
                if ($payment) {
                    $payment->update([
                        'status' => 'failed',
                        'error_message' => json_encode($validated['error'])
                    ]);

                    $payment->booking->update([
                        'status' => 'payment_failed'
                    ]);

                    Log::info('Updated booking status to payment_failed for order: ' . $validated['razorpay_order_id']);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Payment failure logged'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to log payment failure: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to log payment failure'
            ], 500);
        }
    }

    /**
     * Debug endpoint to check Razorpay configuration
     */
    public function checkConfig()
    {
        $keySet = !empty($this->razorpayKey);
        $secretSet = !empty($this->razorpaySecret);
        
        return response()->json([
            'razorpay_key_set' => $keySet,
            'razorpay_secret_set' => $secretSet,
            'api_configured' => $this->isConfigured,
            'environment' => env('APP_ENV'),
            'key_prefix' => $keySet ? (substr($this->razorpayKey, 0, 7) . '...') : 'Not set',
            'key_length' => $keySet ? strlen($this->razorpayKey) : 0,
            'secret_length' => $secretSet ? strlen($this->razorpaySecret) : 0
        ]);
    }

    /**
     * Get Payment Status
     */
    public function getPaymentStatus($bookingId)
    {
        try {
            $booking = Booking::findOrFail($bookingId);
            $payment = Payment::where('booking_id', $bookingId)->first();

            return response()->json([
                'status' => 'success',
                'booking_status' => $booking->status,
                'payment_status' => $payment ? $payment->status : 'not_created',
                'payment' => $payment
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get payment status: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get payment status'
            ], 500);
        }
    }
}