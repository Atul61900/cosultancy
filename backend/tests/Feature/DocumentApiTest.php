<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_download_documents(): void
    {
        $document = $this->documentFor(User::factory()->create());

        $this->getJson("/api/documents/{$document->id}/file")->assertUnauthorized();
    }

    public function test_uploaded_documents_are_stored_privately_and_served_to_their_owner(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $student = User::factory()->create();

        $this->actingAs($student, 'sanctum')->post('/api/documents', [
            'country' => 'australia',
            'study_level' => "Bachelor's",
            'document_name' => 'Passport',
            'file' => UploadedFile::fake()->create('passport.pdf', 120, 'application/pdf'),
        ])->assertCreated();

        $document = Document::query()->firstOrFail();

        // Personal documents must never be reachable through the public
        // storage symlink.
        Storage::disk('local')->assertExists($document->file_path);
        Storage::disk('public')->assertMissing($document->file_path);

        $this->assertSame($student->id, $document->user_id);
        $this->assertSame("/api/documents/{$document->id}/file", $document->file_url);

        $this->actingAs($student, 'sanctum')
            ->get("/api/documents/{$document->id}/file")
            ->assertOk();
    }

    public function test_another_student_cannot_download_someone_elses_document(): void
    {
        Storage::fake('local');

        $document = $this->documentFor(User::factory()->create());
        Storage::disk('local')->put($document->file_path, 'private');

        $this->actingAs(User::factory()->create(), 'sanctum')
            ->getJson("/api/documents/{$document->id}/file")
            ->assertForbidden();
    }

    public function test_deleting_a_document_removes_the_stored_file(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $document = $this->documentFor($owner);
        Storage::disk('local')->put($document->file_path, 'private');

        $this->actingAs($owner, 'sanctum')
            ->deleteJson("/api/documents/{$document->id}")
            ->assertNoContent();

        Storage::disk('local')->assertMissing($document->file_path);
        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
    }

    private function documentFor(User $user): Document
    {
        return Document::query()->create([
            'user_id' => $user->id,
            'country' => 'australia',
            'study_level' => "Bachelor's",
            'document_name' => 'Passport',
            'file_path' => 'documents/'.$user->id.'/passport.pdf',
            'original_name' => 'passport.pdf',
            'mime_type' => 'application/pdf',
            'size' => 1024,
            'status' => Document::STATUS_PENDING_REVIEW,
        ]);
    }
}
