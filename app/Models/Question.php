<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'topic_id', 'material_id', 'indicator_id', 'practice_role', 'type', 'difficulty', 'dimension', 'subscale', 'is_reverse', 'question_text',
    'image_path', 'explanation', 'source', 'points', 'is_active', 'created_by',
])]
class Question extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_reverse' => 'boolean',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /** Butir sikap ASPS: dijawab dengan skala 1–5, tidak memiliki kunci jawaban. */
    public const TYPE_ATTITUDE = 'skala_sikap';

    public function isAttitude(): bool
    {
        return $this->type === self::TYPE_ATTITUDE;
    }

    /**
     * Skor butir sikap dari pilihan 1–5; butir negatif (hambatan) diskor terbalik.
     */
    public function attitudeValue(?QuestionOption $option): ?int
    {
        $value = $option ? (int) $option->label : 0;

        if ($value < 1 || $value > 5) {
            return null;
        }

        return $this->is_reverse ? 6 - $value : $value;
    }

    /**
     * Modul yang diukur soal ini (satu soal dapat dipetakan ke beberapa modul).
     */
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class)->withTimestamps();
    }

    /**
     * ID modul soal: dari pemetaan question_topic, atau topik utama bila belum dipetakan.
     *
     * @return list<int>
     */
    public function moduleIds(): array
    {
        $ids = $this->relationLoaded('topics') ? $this->topics->pluck('id')->all() : $this->topics()->pluck('topics.id')->all();

        return $ids ?: array_filter([$this->topic_id]);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(CompetencyIndicator::class, 'indicator_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order');
    }

    public function correctOption(): HasOne
    {
        return $this->hasOne(QuestionOption::class)->where('is_correct', true);
    }

    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'test_questions')
            ->withPivot('order')
            ->withTimestamps();
    }
}
