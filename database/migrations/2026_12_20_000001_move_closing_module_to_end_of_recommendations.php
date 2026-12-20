<?php

use App\Models\Topic;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Modul penutup (M13 Kewaspadaan Transmisi) dipindah ke urutan terakhir pada rekomendasi belajar yang sudah ada,
 * setelah materi wajib pelengkap.
 */
return new class extends Migration
{
    public function up(): void
    {
        $closingId = DB::table('topics')->where('code', Topic::CLOSING_CODE)->value('id');

        if (! $closingId) {
            return;
        }

        $userIds = DB::table('recommendations')->where('topic_id', $closingId)->distinct()->pluck('user_id');

        foreach ($userIds as $userId) {
            $rows = DB::table('recommendations')->where('user_id', $userId)->orderBy('priority')->orderBy('id')->get(['id', 'topic_id']);
            $ordered = $rows->reject(fn ($r) => $r->topic_id === $closingId)->concat($rows->where('topic_id', $closingId))->values();

            foreach ($ordered as $i => $row) {
                DB::table('recommendations')->where('id', $row->id)->update(['priority' => $i + 1]);
            }
        }
    }

    public function down(): void
    {
        // Urutan lama tidak perlu dipulihkan.
    }
};
