<?php

namespace App\Modules\PKM\Services;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Support\PrivateFileStorage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmSubmissionService
{
    public function __construct(private PrivateFileStorage $files) {}

    public function create(User $actor, PkmTeam $team, array $data, array $documents = []): PkmSubmission
    {
        if ($team->submission()->exists()) {
            throw ValidationException::withMessages(['title' => 'Tim ini sudah memiliki proposal.']);
        }

        return DB::transaction(function () use ($actor, $team, $data, $documents) {
            $submission = $team->submission()->create([
                'title' => $data['title'], 'abstract' => $data['abstract'] ?? null, 'status' => PkmStatus::Draft,
            ]);
            $this->storeDocuments($submission, $documents, $data['type'] ?? 'draft', $actor);
            $this->history($submission, null, PkmStatus::Draft, $actor);

            return $submission;
        });
    }

    public function update(PkmSubmission $submission, User $actor, array $data, array $documents = []): PkmSubmission
    {
        return DB::transaction(function () use ($submission, $actor, $data, $documents) {
            $submission->update(['title' => $data['title'], 'abstract' => $data['abstract'] ?? null]);
            $this->storeDocuments($submission, $documents, $data['type'] ?? 'proposal', $actor);

            return $submission->refresh();
        });
    }

    /** "Sistem memvalidasi data dan dokumen" lalu status menunggu dosen/admin. */
    public function submit(PkmSubmission $submission, User $actor): PkmSubmission
    {
        $target = $submission->status->submitTarget();

        if (! $target) {
            throw ValidationException::withMessages(['status' => 'Proposal pada status ini tidak dapat dikirim.']);
        }
        if ($submission->team->supervisors()->doesntExist()) {
            throw ValidationException::withMessages(['status' => 'Tentukan dosen pembimbing terlebih dahulu.']);
        }
        if ($submission->documents()->doesntExist() || blank($submission->abstract)) {
            throw ValidationException::withMessages(['documents' => 'Lengkapi abstrak dan unggah dokumen proposal sebelum mengirim.']);
        }

        return DB::transaction(function () use ($submission, $actor, $target) {
            $from = $submission->status;
            $submission->update(['status' => $target]);
            $this->history($submission, $from, $target, $actor);
            PkmStatusChanged::dispatch($submission, $from, $target, $actor);

            return $submission;
        });
    }

    private function storeDocuments(PkmSubmission $s, array $documents, string $type, User $by): void
    {
        foreach ($documents as $file) {
            $s->documents()->create($this->files->store($file, "pkm/{$s->id}") + ['type' => $type, 'uploaded_by' => $by->id]);
        }
    }

    private function history(PkmSubmission $s, ?PkmStatus $from, PkmStatus $to, ?User $by): void
    {
        $s->histories()->create(['from_status' => $from?->value, 'to_status' => $to->value, 'changed_by' => $by?->id]);
    }
}
