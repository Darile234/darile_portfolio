<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\CvDocument;
use App\Support\Uploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CV files live on the private "local" disk; only the active one is downloadable publicly.
 */
class CvController extends Controller
{
    public function index(): View
    {
        return view('admin.cv.index', ['documents' => CvDocument::latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'cv' => ['required', Uploads::pdf(10240)],
            'activate' => ['boolean'],
        ]);

        $file = $request->file('cv');

        // Belt and braces: the file must really start with the PDF signature.
        $handle = fopen($file->getRealPath(), 'rb');
        $signature = fread($handle, 5);
        fclose($handle);
        if ($signature !== '%PDF-') {
            throw ValidationException::withMessages(['cv' => 'The file is not a valid PDF document.']);
        }

        $path = $file->storeAs('cv', Str::lower(Str::random(32)).'.pdf', 'local');
        $original = Str::limit(preg_replace('/[^\w.\- ]+/u', '', $file->getClientOriginalName()) ?: 'cv.pdf', 250, '');

        $cv = CvDocument::create(['original_name' => $original, 'path' => $path, 'size' => $file->getSize()]);

        if ($request->boolean('activate', true) || ! CvDocument::active()->exists()) {
            $cv->activate();
        }

        Activity::record('uploaded', "Uploaded CV \"{$original}\"", $cv);

        return back()->with('success', $cv->is_active ? 'CV uploaded and now downloadable from your website.' : 'CV uploaded.');
    }

    public function activate(CvDocument $cv): RedirectResponse
    {
        $cv->activate();
        Activity::record('updated', "Set \"{$cv->original_name}\" as the downloadable CV", $cv);

        return back()->with('success', 'This CV is now the downloadable version.');
    }

    /** Lets the admin preview any stored CV (active or not). */
    public function show(CvDocument $cv): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($cv->path), 404);

        return Storage::disk('local')->response($cv->path, $cv->original_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(CvDocument $cv): RedirectResponse
    {
        Storage::disk('local')->delete($cv->path);
        $name = $cv->original_name;
        $wasActive = $cv->is_active;
        $cv->delete();

        Activity::record('deleted', "Deleted CV \"{$name}\"");

        return back()->with('success', $wasActive
            ? 'CV deleted. There is no downloadable CV until you activate or upload another one.'
            : 'CV deleted.');
    }
}
