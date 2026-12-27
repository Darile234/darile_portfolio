<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CvDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    /** Streams the active CV from private storage. */
    public function download(): StreamedResponse
    {
        $cv = CvDocument::current();

        abort_if(! $cv || ! Storage::disk('local')->exists($cv->path), 404);

        $cv->increment('download_count');

        return Storage::disk('local')->download($cv->path, 'Darile-Wilson-CV.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
