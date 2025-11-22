<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    // --- VIEW PAGE ---
    public function index()
    {
        return view('admin.coupons');
    }

    // ==========================================
    //               API ENDPOINTS
    // ==========================================

    public function getCoupons()
    {
        $coupons = Coupon::latest()->get();
        return response()->json($coupons);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:coupons,code|max:50',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        Coupon::create($request->all());
        return response()->json(['success' => true, 'message' => 'Coupon created successfully!']);
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::find($id);
        if (!$coupon) return response()->json(['success' => false, 'message' => 'Coupon not found']);

        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons')->ignore($id)],
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        $coupon->update($request->all());
        return response()->json(['success' => true, 'message' => 'Coupon updated successfully!']);
    }

    public function destroy($id)
    {
        Coupon::destroy($id);
        return response()->json(['success' => true, 'message' => 'Coupon deleted successfully!']);
    }
}