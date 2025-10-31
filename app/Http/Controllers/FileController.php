<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function show(Request $request, $path)
    {
        $decodedPath = str_replace('..', '', urldecode($path));

        // Coba baca dari disk public (storage/app/public)
        if (Storage::disk('public')->exists($decodedPath)) {
            $mime = Storage::disk('public')->mimeType($decodedPath) ?: 'application/octet-stream';
            $filename = basename($decodedPath);

            return new StreamedResponse(function () use ($decodedPath) {
                echo Storage::disk('public')->get($decodedPath);
            }, 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        // Fallback: langsung pakai path absolut bila file tersimpan manual
        $absolutePath = storage_path('app/public/' . $decodedPath);
        if (is_file($absolutePath)) {
            return response()->file($absolutePath);
        }

        abort(404);
    }
}


