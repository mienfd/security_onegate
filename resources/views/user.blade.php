<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Selamat datang, <strong>{{ Auth::user()->name }}</strong>! 
                    Anda login sebagai <span class="text-green-600">User</span>.
                </div>
            </div>

            <!-- Menu laporan -->
            <div class="mt-4 flex gap-3">
                <a href="{{ route('reports.index') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                   📄 Lihat Laporan Saya
                </a>

                <a href="{{ route('reports.create') }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg">
                   ➕ Tambah Laporan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
