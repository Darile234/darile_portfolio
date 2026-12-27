<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CvDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    /**
     * Streams the active CV from private storage. While no CV has been uploaded, the "Download CV"
     * button still works: it takes the visitor to the contact form to request it.
     */
    public function download(): StreamedResponse|RedirectResponse
    {
        $cv = CvDocument::current();

        if (! $cv || ! Storage::disk('local')->exists($cv->path)) {
            return redirect()->route('contact.create', ['subject' => 'CV request'])
                ->with('contact_info', 'My latest CV is being updated. Send a short message and I will email it to you.');
        }

        $cv->increment('download_count');

        return Storage::disk('local')->download($cv->path, 'Darile-Wilson-CV.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
