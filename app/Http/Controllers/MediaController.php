<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function show(string $folder, string $filename): BinaryFileResponse
    {
        if (! in_array($folder, ['posters', 'qris'], true)) {
            abort(404);
        }

        $safeName = basename($filename);
        $path = "{$folder}/{$safeName}";

        if (! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($path), [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
