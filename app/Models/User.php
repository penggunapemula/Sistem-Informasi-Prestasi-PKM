<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function lecturerProfile(): HasOne
    {
        return $this->hasOne(LecturerProfile::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    /** Skema PKM yang dapat dibimbing dosen ini. */
    public function pkmSchemes(): BelongsToMany
    {
        return $this->belongsToMany(\App\Modules\PKM\Models\PkmScheme::class, 'lecturer_pkm_schemes', 'lecturer_id', 'scheme_id')->withTimestamps();
    }

    public function signatoryAssignments(): HasMany
    {
        return $this->hasMany(\App\Modules\Surat\Models\SignatoryAssignment::class);
    }

    public function scopeRole(Builder $query, UserRole $role): Builder
    {
        return $query->where('role', $role->value);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isDosen(): bool
    {
        return $this->role === UserRole::Dosen;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === UserRole::Mahasiswa;
    }

    public function isPetugasProdi(): bool
    {
        return $this->role === UserRole::PetugasProdi;
    }

    public function isPetugasDekanat(): bool
    {
        return $this->role === UserRole::PetugasDekanat;
    }

    public function isStaff(): bool
    {
        return $this->role->isStaff();
    }

    /** Fakultas yang menjadi wilayah kerja pengguna (petugas/dosen), bila ada. */
    public function scopeFacultyId(): ?int
    {
        return match ($this->role) {
            UserRole::PetugasProdi => $this->staffProfile?->studyProgram?->faculty_id ?? $this->staffProfile?->faculty_id,
            UserRole::PetugasDekanat => $this->staffProfile?->faculty_id,
            UserRole::Dosen => $this->lecturerProfile?->faculty_id,
            default => null,
        };
    }

    /** Inisial untuk avatar. */
    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
