<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function show(Document $document)
    {
        if (Auth::user()->role !== 'superuser' && $document->user_id !== Auth::id()) {
            abort(403);
        }

        $path = $document->stored_filename;

        if (!Storage::exists($path)) {
            abort(404);
        }

        return response()->file(Storage::path($path));
    }

    public function showSigned(Document $document)
    {
        if (Auth::user()->role !== 'superuser' && $document->user_id !== Auth::id()) {
            abort(403);
        }

        if ($document->status !== 'signed' || !$document->signed_filename) {
            abort(404);
        }

        $path = $document->signed_filename;

        if (!Storage::exists($path)) {
            abort(404);
        }

        return response()->file(Storage::path($path));
    }
}
