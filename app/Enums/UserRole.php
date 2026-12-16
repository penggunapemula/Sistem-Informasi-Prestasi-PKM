<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Dosen = 'dosen';
    case Mahasiswa = 'mahasiswa';
    case PetugasProdi = 'petugas_prodi';
    case PetugasDekanat = 'petugas_dekanat';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Dosen => 'Dosen',
            self::Mahasiswa => 'Mahasiswa',
            self::PetugasProdi => 'Petugas Program Studi',
            self::PetugasDekanat => 'Petugas Dekanat',
        };
    }

    public function dashboardRoute(): string
    {
        return 'dashboard.'.$this->value;
    }

    /** Petugas administrasi surat (bukan dosen/penandatangan). */
    public function isStaff(): bool
    {
        return in_array($this, [self::PetugasProdi, self::PetugasDekanat], true);
    }
}
