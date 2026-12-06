<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['member_id', 'assessed_by', 'assessment_date', 'note_accuracy', 'tempo', 'teamwork', 'overall_score', 'evaluation_notes'])]
class SkillAssessment extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'assessment_date' => 'date',
            'overall_score' => 'decimal:2',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
