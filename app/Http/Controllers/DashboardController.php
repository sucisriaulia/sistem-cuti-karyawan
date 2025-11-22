<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        if ($user->role === 'hrd') {
            return $this->hrdDashboard();
        }

        if ($user->role === 'ketua_divisi') {
            return $this->ketuaDashboard();
        }

        return $this->karyawanDashboard();
    }

    private function adminDashboard()
    {
        $data = [
            'totalUsers'      => User::count(),
            'activeUsers'     => User::where('is_active', true)->count(),
            'inactiveUsers'   => User::where('is_active', false)->count(),
            'totalDivisions'  => Division::count(),
            'pendingLeaves'   => LeaveRequest::where('status', 'pending')->count(),
            'thisMonthLeaves' => LeaveRequest::whereMonth('created_at', date('m'))->count(),
        ];

        return view('dashboard.admin', $data);
    }

    private function hrdDashboard()
    {
        $data = [
            'pendingApprovals' => LeaveRequest::whereIn('status', ['pending', 'approved_by_leader'])->count(),
            'thisMonthLeaves'  => LeaveRequest::whereMonth('created_at', date('m'))->count(),
            'approvedLeaves'   => LeaveRequest::where('status', 'approved')->count(),
            'rejectedLeaves'   => LeaveRequest::where('status', 'rejected')->count(),
            'divisions'        => Division::withCount('members')->get(),
        ];

        return view('dashboard.hrd', $data);
    }

    private function ketuaDashboard()
    {
        $user = auth()->user();

        $data = [
            'pendingApprovals' => LeaveRequest::where('status', 'pending')
                ->whereHas('user', function ($q) use ($user) {
                    $q->where('division_id', $user->division_id)
                      ->where('id', '!=', $user->id);
                })->count(),

            'myDivisionMembers' => User::where('division_id', $user->division_id)
                                       ->where('id', '!=', $user->id)
                                       ->count(),

            'todayApprovedLeaves' => LeaveRequest::where('status', 'approved')
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->whereHas('user', function ($q) use ($user) {
                    $q->where('division_id', $user->division_id);
                })->count(),

            'myLeaveQuota' => $user->leaveQuota,
        ];

        return view('dashboard.ketua', $data);
    }

    private function karyawanDashboard()
    {
        $user = auth()->user();

        $data = [
            'leaveQuota'         => $user->leaveQuota,
            'totalLeaveRequests' => $user->leaveRequests()->count(),
            'pendingLeaves'      => $user->leaveRequests()->where('status', 'pending')->count(),
            'approvedLeaves'     => $user->leaveRequests()->where('status', 'approved')->count(),
            'lastLeaveRequest'   => $user->leaveRequests()->latest()->first(),
        ];

        return view('dashboard.karyawan', $data);
    }
}
