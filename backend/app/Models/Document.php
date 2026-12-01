<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Fillable(['user_id', 'country', 'study_level', 'document_name', 'file_path', 'original_name', 'mime_type', 'size', 'status', 'reviewer_notes', 'reviewed_by', 'reviewed_at'])]
class Document extends Model
{
    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_NEEDS_REVISION = 'needs_revision';

    /**
     * Expose a stable, access-controlled download URL to API clients.
     *
     * @var list<string>
     */
    protected $appends = ['file_url'];

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING_REVIEW,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
            self::STATUS_NEEDS_REVISION,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Uploaded documents are private personal data (IDs, transcripts,
     * passports). They live on the private disk and are only reachable through
     * an authorising route, never through the public storage symlink.
     *
     * Records created before this change stored a full public URL; those keep
     * resolving to their original location so nothing breaks.
     */
    public function isExternalFile(): bool
    {
        return is_string($this->file_path)
            && preg_match('#^https?://#i', $this->file_path) === 1;
    }

    /**
     * Same-origin URL that streams the file after an authorisation check.
     */
    public function getFileUrlAttribute(): ?string
    {
        if (! is_string($this->file_path) || $this->file_path === '') {
            return null;
        }

        if ($this->isExternalFile()) {
            return $this->file_path;
        }

        return route('documents.file', ['document' => $this->getKey()], absolute: false);
    }

    /**
     * Stream the stored file (or redirect to a legacy public URL).
     *
     * @throws NotFoundHttpException
     */
    public function downloadResponse(): StreamedResponse|RedirectResponse
    {
        if ($this->isExternalFile()) {
            return redirect()->away((string) $this->file_path);
        }

        $disk = Storage::disk('local');

        if (! is_string($this->file_path) || $this->file_path === '' || ! $disk->exists($this->file_path)) {
            abort(404);
        }

        return $disk->download(
            $this->file_path,
            $this->original_name ?: basename($this->file_path),
            [
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }

    /**
     * Remove the underlying file from private storage when the record is
     * deleted so personal documents are not retained after a deletion request.
     */
    public function deleteStoredFile(): void
    {
        if ($this->isExternalFile() || ! is_string($this->file_path) || $this->file_path === '') {
            return;
        }

        $disk = Storage::disk('local');

        if ($disk->exists($this->file_path)) {
            $disk->delete($this->file_path);
        }
    }
}
