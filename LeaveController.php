<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use App\Models\Employee;

class LeaveController extends Controller
{
    // Get all leaves
    public function index()
    {
        $leaves = Leave::with('employee')->latest()->get();

        return response()->json($leaves);
    }

    // Create leave
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'leave_type' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'reason' => 'required',
        ]);

        $leave = Leave::create([
            'employee_id' => $request->employee_id,
            'leave_type' => $request->leave_type,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Leave request created successfully',
            'leave' => $leave
        ]);
    }

    // Single leave
    public function show($id)
    {
        $leave = Leave::with('employee')->findOrFail($id);

        return response()->json($leave);
    }

    // Update leave
    public function update(Request $request, $id)
    {
        $leave = Leave::findOrFail($id);

        $leave->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Leave status updated successfully'
        ]);
    }

    // Delete leave
    public function destroy($id)
    {
        $leave = Leave::findOrFail($id);

        $leave->delete();

        return response()->json([
            'message' => 'Leave deleted successfully'
        ]);
    }
}
