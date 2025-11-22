<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::withCount('members')
            ->with('leader')
            ->when(request('search'), function($query) {
                $query->where('name', 'like', '%' . request('search') . '%');
            })
            ->latest()
            ->paginate(10);

        return view('admin.divisions.index', compact('divisions'));
    }

    public function create()
    {
        // Ambil user dengan role ketua_divisi yang belum memiliki divisi
        $availableLeaders = User::where('role', 'ketua_divisi')
            ->whereNull('division_id')
            ->orWhereNotIn('id', Division::whereNotNull('leader_id')->pluck('leader_id'))
            ->get();

        return view('admin.divisions.create', compact('availableLeaders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:divisions',
            'description' => 'nullable|string',
            'leader_id' => 'nullable|exists:users,id',
        ]);

        $validated['established_date'] = now();

        $division = Division::create($validated);

        // Update division_id pada leader
        if ($validated['leader_id']) {
            User::find($validated['leader_id'])->update([
                'division_id' => $division->id
            ]);
        }

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil ditambahkan');
    }

    public function show(Division $division)
    {
        $division->load('members', 'leader');
        
        // User yang bisa ditambahkan sebagai member (karyawan tanpa divisi)
        $availableMembers = User::where('role', 'karyawan')
            ->whereNull('division_id')
            ->get();

        return view('admin.divisions.show', compact('division', 'availableMembers'));
    }

    public function edit(Division $division)
    {
        $availableLeaders = User::where('role', 'ketua_divisi')
            ->where(function($query) use ($division) {
                $query->whereNull('division_id')
                      ->orWhere('division_id', $division->id)
                      ->orWhereNotIn('id', Division::where('id', '!=', $division->id)
                          ->whereNotNull('leader_id')
                          ->pluck('leader_id'));
            })
            ->get();

        return view('admin.divisions.edit', compact('division', 'availableLeaders'));
    }

    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name,' . $division->id,
            'description' => 'nullable|string',
            'leader_id' => 'nullable|exists:users,id',
        ]);

        // Update division_id pada leader lama (set null)
        if ($division->leader_id && $division->leader_id != $validated['leader_id']) {
            User::find($division->leader_id)->update(['division_id' => null]);
        }

        $division->update($validated);

        // Update division_id pada leader baru
        if ($validated['leader_id']) {
            User::find($validated['leader_id'])->update([
                'division_id' => $division->id
            ]);
        }

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diupdate');
    }

    public function destroy(Division $division)
    {
        // Set division_id members jadi null
        User::where('division_id', $division->id)->update(['division_id' => null]);

        $division->delete();

        return redirect()->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil dihapus');
    }

    public function addMember(Request $request, Division $division)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        User::find($request->user_id)->update([
            'division_id' => $division->id
        ]);

        return redirect()->route('admin.divisions.show', $division)
            ->with('success', 'Member berhasil ditambahkan ke divisi');
    }

    public function removeMember(Division $division, User $user)
    {
        $user->update(['division_id' => null]);

        return redirect()->route('admin.divisions.show', $division)
            ->with('success', 'Member berhasil dihapus dari divisi');
    }
}