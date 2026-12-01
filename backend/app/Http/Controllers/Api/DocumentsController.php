<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $documents = Document::query()
            ->forUser($user->id)
            ->latest()
            ->get();

        return response()->json($documents);
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $payload = $request->payload();
        /** @var UploadedFile $file */
        $file = $payload['file'];

        // Personal documents are stored on the private disk. Laravel generates
        // a random filename, so the stored path is not guessable even before
        // the authorisation check on the download route.
        $path = $file->store('documents/'.$user->id, 'local');

        $document = Document::query()->create([
            'user_id' => $user->id,
            'country' => $payload['country'],
            'study_level' => $payload['study_level'],
            'document_name' => $payload['document_name'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => Document::STATUS_PENDING_REVIEW,
        ]);

        return response()->json($document, 201);
    }

    /**
     * Stream an uploaded document to its owner (or an administrator).
     */
    public function file(Request $request, Document $document): StreamedResponse|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        if ($document->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        return $document->downloadResponse();
    }

    public function destroy(Request $request, Document $document): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        if ($document->user_id !== $user->id) {
            abort(403);
        }

        $document->deleteStoredFile();
        $document->delete();

        return response()->json(null, 204);
    }
}
