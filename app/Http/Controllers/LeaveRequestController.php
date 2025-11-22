<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->with('approvals.approver')
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->latest()
            ->paginate(10);

        return view('leave-requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        $user = auth()->user();
        $leaveQuota = $user->leaveQuota;

        return view('leave-requests.create', compact('leaveQuota'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'leave_type' => 'required|in:tahunan,sakit',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'address_during_leave' => 'required|string',
            'emergency_contact' => 'required|string',
            'doctor_note' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // Hitung total hari kerja (Senin-Jumat)
        $totalDays = $this->calculateWorkingDays($validated['start_date'], $validated['end_date']);

        // Validasi untuk cuti tahunan
        if ($validated['leave_type'] === 'tahunan') {
            // Cek minimal H-3
            $startDate = Carbon::parse($validated['start_date']);
            if ($startDate->diffInDays(now(), false) > -3) {
                return back()->withErrors(['start_date' => 'Cuti tahunan harus diajukan minimal H-3'])->withInput();
            }

            // Cek kuota
            $quota = $user->leaveQuota;
            if (!$quota || $quota->remaining_quota < $totalDays) {
                return back()->withErrors(['start_date' => 'Kuota cuti tidak mencukupi'])->withInput();
            }
        }

        // Validasi untuk cuti sakit
        if ($validated['leave_type'] === 'sakit') {
            if (!$request->hasFile('doctor_note')) {
                return back()->withErrors(['doctor_note' => 'Surat dokter wajib dilampirkan untuk cuti sakit'])->withInput();
            }
        }

        // Upload surat dokter jika ada
        if ($request->hasFile('doctor_note')) {
            $validated['doctor_note'] = $request->file('doctor_note')->store('doctor-notes', 'public');
        }

        // Simpan leave request
        $validated['user_id'] = $user->id;
        $validated['request_date'] = now();
        $validated['total_days'] = $totalDays;
        $validated['status'] = 'pending';

        LeaveRequest::create($validated);

        return redirect()->route('leave-requests.index')
            ->with('success', 'Pengajuan cuti berhasil dibuat');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        // Pastikan user hanya bisa lihat leave request sendiri
        if ($leaveRequest->user_id !== auth()->id()) {
            abort(403);
        }

        $leaveRequest->load('approvals.approver', 'user.division');

        return view('leave-requests.show', compact('leaveRequest'));
    }

    public function cancel(LeaveRequest $leaveRequest)
    {
        // Pastikan milik user yang login
        if ($leaveRequest->user_id !== auth()->id()) {
            abort(403);
        }

        // Hanya bisa cancel jika status pending
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang bisa dibatalkan');
        }

        $leaveRequest->update([
            'status' => 'cancelled',
            'cancellation_reason' => request('reason', 'Dibatalkan oleh user')
        ]);

        // Kembalikan kuota jika cuti tahunan
        if ($leaveRequest->leave_type === 'tahunan') {
            $quota = $leaveRequest->user->leaveQuota;
            if ($quota) {
                $quota->restoreQuota($leaveRequest->total_days);
            }
        }

        return redirect()->route('leave-requests.index')
            ->with('success', 'Pengajuan cuti berhasil dibatalkan');
    }

    private function calculateWorkingDays($startDate, $endDate)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = 0;

        while ($start->lte($end)) {
            // Hitung hanya Senin-Jumat (1-5)
            if ($start->dayOfWeek >= 1 && $start->dayOfWeek <= 5) {
                $days++;
            }
            $start->addDay();
        }

        return $days;
    }
}