<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Laporan Baru') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Kode Laporan</label>
                        <input type="text" name="kode" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Jenis</label>
                        <select name="jenis" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Surat Terima Jaga">Surat Terima Jaga</option>
                            <option value="Kejadian">Kejadian</option>
                            <option value="Patroli">Patroli</option>
                            <option value="P2K3">P2K3</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Tanggal</label>
                        <input type="date" name="tanggal" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Lokasi</label>
                        <select name="lokasi" class="w-full border rounded p-2" required>
                            <option value="Kuala Tanjung">Kuala Tanjung</option>
                            <option value="Tanjung Gading">Tanjung Gading</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Shift</label>
                        <select name="shift" class="w-full border rounded p-2" required>
                            <option value="1">Shift 1</option>
                            <option value="2">Shift 2</option>
                            <option value="3">Shift 3</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Judul</label>
                        <input type="text" name="judul" class="w-full border rounded p-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="w-full border rounded p-2" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Lampiran (opsional)</label>
                        <input type="file" name="lampiran" class="w-full">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                        Simpan Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
