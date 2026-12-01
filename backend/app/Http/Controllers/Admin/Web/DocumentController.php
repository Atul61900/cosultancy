<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDocumentStatusRequest;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    private const STATUSES = ['pending_review', 'approved', 'rejected', 'needs_revision'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $documents = Document::query()
            ->with('user:id,name,email')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('document_name', 'like', "%{$search}%")
                        ->orWhere('original_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.documents.index', [
            'documents' => $documents,
            'statuses' => self::STATUSES,
            'filters' => ['search' => $search, 'status' => $status],
        ]);
    }

    public function show(Document $document): View
    {
        $document->load('user:id,name,email');

        return view('admin.documents.show', [
            'document' => $document,
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Stream an uploaded document to the signed-in administrator.
     *
     * Documents are private personal data, so they are served through this
     * session-protected route instead of the public storage symlink.
     */
    public function file(Document $document): StreamedResponse|RedirectResponse
    {
        return $document->downloadResponse();
    }

    public function updateStatus(UpdateDocumentStatusRequest $request, Document $document): RedirectResponse
    {
        $payload = $request->payload();

        $document->update([
            'status' => $payload['status'],
            'reviewer_notes' => $payload['reviewer_notes'],
            'reviewed_by' => $request->user('web')?->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.documents.show', $document)
            ->with('status', 'Document review updated.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $document->deleteStoredFile();
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('status', 'Document deleted.');
    }
}
