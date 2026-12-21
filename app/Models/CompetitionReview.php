<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CompetitionReview extends Model
{
    /** Rubrik umum: kriteria => bobot (total 100). */
    public const RUBRIC = ['Kreativitas' => 30, 'Kelayakan' => 30, 'Dampak' => 20, 'Penulisan' => 20];
    protected $guarded = ['id'];
    protected $casts = ['scores' => 'array', 'submitted_at' => 'datetime'];

    public function registration() { return $this->belongsTo(CompetitionRegistration::class, 'competition_registration_id'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
}
