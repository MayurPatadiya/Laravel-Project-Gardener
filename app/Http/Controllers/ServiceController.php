<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service; // Only one model needed now!
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    // --- VIEW PAGE ---
    public function index()
    {
        return view('admin.services');
    }

    // ==========================================
    //               UNIFIED API
    // ==========================================

    /**
     * Get items based on type ('service' or 'addon')
     */
    public function getServices(Request $request)
    {
        // If request has ?type=addon, return addons, else return services
        $type = $request->query('type', 'service'); 
        $data = Service::where('type', $type)->latest()->get();
        return response()->json($data);
    }

    /**
     * Store a new item (Service OR Addon)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:service,addon',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            // Duration required only if type is service
            'duration' => 'required_if:type,service|nullable|numeric',
            // Price required only if type is addon
            'price' => 'required_if:type,addon|nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        Service::create($request->all());
        return response()->json(['success' => true, 'message' => ucfirst($request->type) . ' created successfully!']);
    }

    /**
     * Update an item
     */
    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        if (!$service) return response()->json(['success' => false, 'message' => 'Item not found']);

        $service->update($request->all());
        return response()->json(['success' => true, 'message' => 'Updated successfully!']);
    }

    /**
     * Delete an item
     */
    public function destroy($id)
    {
        Service::destroy($id);
        return response()->json(['success' => true, 'message' => 'Deleted successfully!']);
    }
}