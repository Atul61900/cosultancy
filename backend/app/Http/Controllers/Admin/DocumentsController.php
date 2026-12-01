<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDocumentStatusRequest;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocumentsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $documents = Document::query()
            ->with('user:id,name,email')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->get();

        return response()->json($documents);
    }

    public function show(Document $document): JsonResponse
    {
        return response()->json($document->load('user:id,name,email'));
    }

    public function updateStatus(UpdateDocumentStatusRequest $request, Document $document): JsonResponse
    {
        $payload = $request->payload();

        $document->update([
            'status' => $payload['status'],
            'reviewer_notes' => $payload['reviewer_notes'],
            'reviewed_by' => $request->user('sanctum')?->id,
            'reviewed_at' => now(),
        ]);

        return response()->json($document);
    }

    public function destroy(Document $document): JsonResponse
    {
        $document->deleteStoredFile();
        $document->delete();

        return response()->json(['message' => 'Document deleted.']);
    }
}
