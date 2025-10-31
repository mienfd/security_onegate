<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function readReports(): array
    {
        $reportsFile = storage_path('app/reports.json');
        if (file_exists($reportsFile)) {
            return json_decode(file_get_contents($reportsFile), true) ?? [];
        }
        return [];
    }

    public function superadmin()
    {
        if (!session('auth')) return redirect()->route('login');
        $reports = collect($this->readReports());
        $pending = $reports->where('status', 'pending')->sortByDesc('created_at');
        $notifPending = $pending->count();
        $notifList = $pending->take(5)->map(function ($r) {
            return [
                'id' => $r['id'],
                'title' => $r['judul'] ?? ('Laporan ' . ($r['jenis'] ?? '')),
                'status' => $r['status'] ?? 'pending',
                'created_at' => $r['created_at'] ?? null,
            ];
        })->values()->all();
        return view('superadmin', compact('notifPending','notifList'));
    }

    public function admin()
    {
        if (!session('auth')) return redirect()->route('login');
        $reports = collect($this->readReports());
        $pending = $reports->where('status', 'pending')->sortByDesc('created_at');
        $notifPending = $pending->count();
        $notifList = $pending->take(5)->map(function ($r) {
            return [
                'id' => $r['id'],
                'title' => $r['judul'] ?? ('Laporan ' . ($r['jenis'] ?? '')),
                'status' => $r['status'] ?? 'pending',
                'created_at' => $r['created_at'] ?? null,
            ];
        })->values()->all();
        return view('admin', compact('notifPending','notifList'));
    }

    public function user()
    {
        if (!session('auth')) return redirect()->route('login');
        $user = session('user');
        $reports = collect($this->readReports());
        $changed = $reports->where('created_by', $user->id)
            ->filter(function ($r) { return in_array($r['status'] ?? 'pending', ['verified','rejected']); })
            ->sortByDesc('created_at');
        $notifStatus = $changed->count();
        $notifList = $changed->take(5)->map(function ($r) {
            return [
                'id' => $r['id'],
                'title' => $r['judul'] ?? ('Laporan ' . ($r['jenis'] ?? '')),
                'status' => $r['status'] ?? '-',
                'created_at' => $r['created_at'] ?? null,
            ];
        })->values()->all();
        return view('user', ['notifStatus' => $notifStatus, 'notifList' => $notifList]);
    }
}
