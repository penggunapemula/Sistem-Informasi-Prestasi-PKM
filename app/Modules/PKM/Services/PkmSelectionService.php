<?php

namespace App\Modules\PKM\Services;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Seleksi internal kampus, pencatatan ke SIMBELMAWA, dan hasil seleksi eksternal. */
class PkmSelectionService
{
    /** Lolos internal => dicatat ke SIMBELMAWA & menunggu hasil eksternal. */
    public function recordInternalResult(PkmSubmission $submission, User $admin, bool $passed): PkmSubmission
    {
        $this->assertStatus($submission, PkmStatus::InternalSelection);

        return $this->move(
            $submission, $admin,
            $passed ? PkmStatus::WaitingExternal : PkmStatus::FailedInternal,
            $passed ? ['simbelmawa_recorded_at' => now()] : [],
        );
    }

    public function recordExternalResult(PkmSubmission $submission, User $admin, bool $funded): PkmSubmission
    {
        $this->assertStatus($submission, PkmStatus::WaitingExternal);

        return $this->move($submission, $admin, $funded ? PkmStatus::Funded : PkmStatus::NotFunded, ['external_result_at' => now()]);
    }

    private function assertStatus(PkmSubmission $s, PkmStatus $expected): void
    {
        if ($s->status !== $expected) {
            throw ValidationException::withMessages(['status' => 'Status proposal tidak sesuai untuk tindakan ini.']);
        }
    }

    private function move(PkmSubmission $s, User $admin, PkmStatus $to, array $extra = []): PkmSubmission
    {
        return DB::transaction(function () use ($s, $admin, $to, $extra) {
            $from = $s->status;
            $s->update(['status' => $to] + $extra);
            $s->histories()->create(['from_status' => $from->value, 'to_status' => $to->value, 'changed_by' => $admin->id]);
            PkmStatusChanged::dispatch($s, $from, $to, $admin);

            return $s;
        });
    }
}
