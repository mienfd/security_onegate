<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Laporan Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('reports.create') }}" 
               class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg">
                + Tambah Laporan
            </a>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-4 py-2">Kode</th>
                                <th class="border px-4 py-2">Jenis</th>
                                <th class="border px-4 py-2">Tanggal</th>
                                <th class="border px-4 py-2">Shift</th>
                                <th class="border px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reports as $report)
                                <tr>
                                    <td class="border px-4 py-2">{{ $report->kode }}</td>
                                    <td class="border px-4 py-2">{{ $report->jenis }}</td>
                                    <td class="border px-4 py-2">{{ $report->tanggal }}</td>
                                    <td class="border px-4 py-2">{{ $report->shift }}</td>
                                    <td class="border px-4 py-2">
                                        @if($report->status == 'pending')
                                            <span class="text-yellow-600 font-semibold">Pending</span>
                                        @else
                                            <span class="text-green-600 font-semibold">Verified</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center p-4">Belum ada laporan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
