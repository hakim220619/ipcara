<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $nim
 * @property int|null $semester
 * @property string|null $program_studi
 * @property 'L'|'P'|null $jenis_kelamin
 * @property int|null $usia
 * @property string|null $no_hp
 * @property bool|null $pernah_pembelajaran_ppi
 * @property bool|null $pernah_praktik_rs
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'username', 'email', 'password', 'role', 'nim', 'semester', 'program_studi', 'jenis_kelamin', 'usia', 'no_hp', 'pernah_pembelajaran_ppi', 'pernah_praktik_rs'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'semester' => 'integer',
            'usia' => 'integer',
            'pernah_pembelajaran_ppi' => 'boolean',
            'pernah_praktik_rs' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Rekomendasi dihapus lebih dulu: di MySQL, cascade dari users bertabrakan dengan nullOnDelete
     * recommendations.ability_assessment_id saat penilaian kemampuan ikut terhapus.
     */
    protected static function booted(): void
    {
        static::deleting(fn (User $user) => $user->recommendations()->delete());
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Mahasiswa belum menjawab pertanyaan awal (riwayat pembelajaran PPI & praktik RS).
     */
    public function needsInitialSurvey(): bool
    {
        return $this->isMahasiswa() && ($this->pernah_pembelajaran_ppi === null || $this->pernah_praktik_rs === null);
    }

    public function needsPreTest(): bool
    {
        return $this->isMahasiswa() && ! $this->testAttempts()
            ->where('status', 'completed')
            ->whereHas('test', fn ($q) => $q->where('kind', Test::KIND_PRE_TEST))
            ->exists();
    }

    /**
     * Materi wajib mahasiswa dari hasil pre-test: modul prioritas belajar dan materi wajib pelengkap.
     *
     * @return Collection<int, int>
     */
    public function requiredMaterialIds(): Collection
    {
        return $this->recommendations()
            ->whereHas('material', fn ($q) => $q->where('is_published', true))
            ->pluck('material_id')
            ->unique()
            ->values();
    }

    /**
     * Jumlah materi wajib yang sudah tuntas dari seluruh materi wajib.
     * Materi tuntas bila sudah selesai dibaca dan, jika memiliki latihan, sudah mencapai status mastery (skor latihan ≥ 80).
     *
     * @return array{completed: int, total: int}
     */
    public function materialCompletion(): array
    {
        $required = $this->requiredMaterialIds();
        $withPractice = Question::query()->where('practice_role', 'utama')->where('is_active', true)->select('material_id');

        return [
            'completed' => MaterialProgress::query()
                ->where('user_id', $this->id)
                ->where('status', 'selesai')
                ->whereIn('material_id', $required)
                ->where(fn ($q) => $q->where('mastery_status', 'mastery')->orWhereNotIn('material_id', $withPractice))
                ->count(),
            'total' => $required->count(),
        ];
    }

    /**
     * Post-test terbuka setelah pre-test selesai dan seluruh materi wajib tuntas (mastery).
     */
    public function canTakePostTest(): bool
    {
        if (! $this->isMahasiswa() || $this->needsPreTest()) {
            return false;
        }

        ['completed' => $completed, 'total' => $total] = $this->materialCompletion();

        return $completed >= $total;
    }

    public function testAttempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class);
    }

    public function abilityAssessments(): HasMany
    {
        return $this->hasMany(AbilityAssessment::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    public function materialProgress(): HasMany
    {
        return $this->hasMany(MaterialProgress::class);
    }

    public function remedials(): HasMany
    {
        return $this->hasMany(Remedial::class);
    }

    public function learningActivities(): HasMany
    {
        return $this->hasMany(LearningActivity::class);
    }
}
