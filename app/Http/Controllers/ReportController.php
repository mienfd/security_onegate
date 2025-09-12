<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // User lihat laporan miliknya
    public function index()
    {
        $reports = Report::where('created_by', Auth::id())->get();
        return view('reports.index', compact('reports'));
    }

    // Form tambah laporan
    public function create()
    {
        return view('reports.create');
    }

    // Simpan laporan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:reports',
            'jenis' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
            'shift' => 'required',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,png,pdf,docx',
        ]);

        if ($request->hasFile('lampiran')) {
            $validated['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending'; // default sebelum diverifikasi admin

        Report::create($validated);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dibuat');
    }

    // Admin verifikasi laporan
    public function verify($id)
    {
        $report = Report::findOrFail($id);
        $report->status = 'verified';
        $report->save();

        return back()->with('success', 'Laporan berhasil diverifikasi');
    }

    // Super Admin lihat semua laporan
    public function allReports()
    {
        $reports = Report::all();
        return view('reports.all', compact('reports'));
    }
}
