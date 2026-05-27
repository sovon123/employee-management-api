<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Leave;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalEmployees = Employee::count();
        $pendingLeaves  = Leave::where('status', 'pending')->count();
        $approvedLeaves = Leave::where('status', 'approved')->count();

        return response()->json([
            'totalEmployees' => $totalEmployees,
            'pendingLeaves'  => $pendingLeaves,
            'approvedLeaves' => $approvedLeaves,
        ]);
    }
}