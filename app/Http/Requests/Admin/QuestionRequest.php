<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing(['type' => 'pilihan_ganda']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['pilihan_ganda', 'skala_sikap'])],
            'topic_id' => ['required_unless:type,skala_sikap', 'nullable', 'integer', Rule::exists('topics', 'id')],
            'module_ids' => ['nullable', 'array'],
            'module_ids.*' => ['integer', Rule::exists('topics', 'id')],
            'subscale' => ['required_if:type,skala_sikap', 'nullable', 'string', 'max:255'],
            'is_reverse' => ['boolean'],
            'difficulty' => ['required_unless:type,skala_sikap', 'nullable', Rule::in(['mudah', 'sedang', 'sulit'])],
            'question_text' => ['required', 'string', 'max:2000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:1000'],
            'options' => ['exclude_if:type,skala_sikap', 'required', 'array', 'size:4'],
            'options.*' => ['exclude_if:type,skala_sikap', 'required', 'string', 'max:500'],
            'correct_option' => ['exclude_if:type,skala_sikap', 'required', 'integer', 'between:0,3'],
            'is_active' => ['boolean'],
            'in_pre_test' => ['boolean'],
            'in_post_test' => ['boolean'],
            'practice_role' => ['nullable', Rule::in(['utama', 'penguatan', 'remedial'])],
            'material_id' => ['nullable', 'required_with:practice_role', 'integer', Rule::exists('materials', 'id')->where('topic_id', $this->input('topic_id'))],
            'indicator_id' => ['nullable', 'required_with:practice_role', 'integer', Rule::exists('competency_indicators', 'id')->where('material_id', $this->input('material_id'))],
            'tes' => ['nullable', Rule::in(['pre_test', 'post_test', 'latihan'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'topic_id' => 'topik',
            'subscale' => 'dimensi sikap',
            'difficulty' => 'tingkat kesulitan',
            'question_text' => 'teks soal',
            'explanation' => 'pembahasan',
            'source' => 'sumber referensi',
            'options.0' => 'pilihan A',
            'options.1' => 'pilihan B',
            'options.2' => 'pilihan C',
            'options.3' => 'pilihan D',
            'correct_option' => 'kunci jawaban',
            'practice_role' => 'peran latihan',
            'material_id' => 'materi',
            'indicator_id' => 'indikator kompetensi',
        ];
    }
}
