<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    // --- View Page ---
    public function index()
    {
        return view('gardener.schedule'); // Point this to your blade file location
    }

    // --- API: Get List ---
 public function getSchedules(Request $request)
    {
        $query = Schedule::latest();

        $loggedInUser = Auth::user();

        // If logged-in user is gardener → show only his schedules
        if ($loggedInUser->role === 'gardener') {
            $query->where('gardener_id', $loggedInUser->id);
        }

        // Optional search filter
        if (!empty($request->search)) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");

                if (strtotime($search)) {
                    $q->orWhereDate('date', $search);
                }
            });
        }

        return response()->json($query->get());
    }

    // --- API: Create ---
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'time_slots' => 'array',
            'break_slots' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        // Logged-in gardener ID
        $gardenerId = Auth::id();

        $data = $request->only(['name', 'date', 'time_slots', 'break_slots', 'status']);
        $data['gardener_id'] = $gardenerId;

        Schedule::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Schedule created successfully!'
        ]);
    }
    // --- API: Update ---
    public function update(Request $request, $id)
    {
        $schedule = Schedule::find($id);
        if (!$schedule) return response()->json(['success' => false, 'message' => 'Not found']);

        $schedule->update($request->all());
        return response()->json(['success' => true, 'message' => 'Schedule updated successfully!']);
    }

    // --- API: Delete ---
    public function destroy($id)
    {
        Schedule::destroy($id);
        return response()->json(['success' => true, 'message' => 'Schedule deleted successfully!']);
    }
}