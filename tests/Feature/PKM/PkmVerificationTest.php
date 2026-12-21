<?php

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmSubmission;

it('runs dosen approval, admin check, internal selection, SIMBELMAWA and external result', function () {
    $admin = User::factory()->admin()->create();
    $s = PkmSubmission::factory()->status(PkmStatus::WaitingLecturer)->create();
    $lecturer = $s->team->supervisorUsers->first();

    $this->actingAs($lecturer)->post(route('pkm.dosen.review', $s), ['decision' => 'approved'])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::WaitingAdmin);

    $this->actingAs($admin)->post(route('pkm.admin.verify', $s), ['decision' => 'approved'])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::InternalSelection);

    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $s), ['passed' => 1])->assertRedirect();
    $s->refresh();
    expect($s->status)->toBe(PkmStatus::WaitingExternal)->and($s->simbelmawa_recorded_at)->not->toBeNull();

    $this->actingAs($admin)->post(route('pkm.admin.selection.external', $s), ['funded' => 1])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::Funded);
    expect($s->team->leader->notifications()->count())->toBeGreaterThanOrEqual(3);
});

it('handles internal failure and rejection', function () {
    $admin = User::factory()->admin()->create();
    $s = PkmSubmission::factory()->status(PkmStatus::InternalSelection)->create();

    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $s), ['passed' => 0])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::FailedInternal);

    $w = PkmSubmission::factory()->status(PkmStatus::WaitingAdmin)->create();
    $this->actingAs($admin)->post(route('pkm.admin.verify', $w), ['decision' => 'rejected', 'notes' => 'Tidak sesuai'])->assertRedirect();
    expect($w->fresh()->status)->toBe(PkmStatus::RejectedAdmin);
});

it('blocks wrong stage, wrong lecturer, and selection by non-admin', function () {
    $s = PkmSubmission::factory()->status(PkmStatus::WaitingLecturer)->create();

    $this->actingAs(User::factory()->dosen()->create())->post(route('pkm.dosen.review', $s), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->post(route('pkm.admin.verify', $s), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs($s->team->supervisorUsers->first())->post(route('pkm.admin.selection.internal', $s), ['passed' => 1])->assertForbidden();
});
