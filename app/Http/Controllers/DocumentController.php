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
        $this->authorize('view', $document);

        $path = $document->stored_filename;

        if (!Storage::exists($path)) {
            abort(404);
        }

        return response()->download(Storage::path($path), $document->original_filename);
    }

    public function showSigned(Document $document)
    {
        $this->authorize('view', $document);

        if ($document->status !== 'signed' || !$document->signed_filename) {
            abort(404);
        }

        $path = $document->signed_filename;

        if (!Storage::exists($path)) {
            abort(404);
        }

        return response()->download(Storage::path($path), 'signed_' . $document->original_filename);
    }
}
