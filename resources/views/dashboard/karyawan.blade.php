<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Kuota Cuti Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Kuota Cuti Tahunan {{ date('Y') }}</h3>
                    
                    @if($leaveQuota)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600">Total Kuota</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $leaveQuota->total_quota }}</p>
                            <p class="text-xs text-gray-500">hari</p>
                        </div>
                        <div class="text-center p-4 bg-red-50 rounded-lg">
                            <p class="text-sm text-gray-600">Terpakai</p>
                            <p class="text-3xl font-bold text-red-600">{{ $leaveQuota->used_quota }}</p>
                            <p class="text-xs text-gray-500">hari</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600">Sisa Kuota</p>
                            <p class="text-3xl font-bold text-green-600">{{ $leaveQuota->remaining_quota }}</p>
                            <p class="text-xs text-gray-500">hari</p>
                        </div>
                    </div>
                    @else
                    <p class="text-gray-500">Belum ada kuota cuti untuk tahun ini.</p>
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-600">Total Pengajuan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalLeaveRequests }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-600">Menunggu Approval</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $pendingLeaves }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm text-gray-600">Disetujui</p>
                        <p class="text-2xl font-bold text-green-600">{{ $approvedLeaves }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('leave-requests.create') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                            <div class="flex items-center">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="ml-3 font-medium text-gray-900">Ajukan Cuti</span>
                            </div>
                        </a>

                        <a href="{{ route('leave-requests.index') }}" class="block p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                            <div class="flex items-center">
                                <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="ml-3 font-medium text-gray-900">Riwayat Cuti</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>