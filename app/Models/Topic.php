<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'title', 'slug', 'description', 'learning_objectives', 'order', 'is_published', 'is_supplementary'])]
class Topic extends Model
{
    /** Modul penutup: selalu dipelajari paling akhir (setelah materi wajib pelengkap). */
    public const CLOSING_CODE = 'M13';

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            // Modul "Materi Wajib Pelengkap": tidak ada soal langsung di pre-test, wajib dipelajari setelah modul prioritas.
            'is_supplementary' => 'boolean',
        ];
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class)->orderBy('order');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function abilityAssessments(): HasMany
    {
        return $this->hasMany(AbilityAssessment::class);
    }
}
