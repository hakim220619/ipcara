<?php

namespace Database\Seeders\Concerns;

use App\Models\Question;
use App\Models\Test;
use Illuminate\Support\Facades\DB;

trait ReplacesTestQuestions
{
    /**
     * Ganti seluruh soal tes. Soal lama dihapus kecuali yang juga dipakai tes lain.
     *
     * @param  iterable<int, array{0: int, 1: list<array{0: string, 1: string, 2: list<string>, 3: string}>}>  $topicQuestions  [topic_id, soal]
     */
    protected function replaceQuestions(Test $test, iterable $topicQuestions, ?int $authorId): void
    {
        $oldIds = $test->questions()->pluck('questions.id');
        $sharedIds = DB::table('test_questions')->whereIn('question_id', $oldIds)->where('test_id', '!=', $test->id)->pluck('question_id');
        $test->questions()->detach();
        Question::query()->whereIn('id', $oldIds->diff($sharedIds))->delete();

        $order = 0;

        foreach ($topicQuestions as [$topicId, $questions]) {
            foreach ($questions as [$dimension, $text, $options, $answer]) {
                $question = Question::query()->create([
                    'topic_id' => $topicId,
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'dimension' => $dimension,
                    'question_text' => $text,
                    'points' => 1,
                    'created_by' => $authorId,
                ]);

                foreach ($options as $idx => $optionText) {
                    $label = chr(65 + $idx);

                    $question->options()->create([
                        'label' => $label,
                        'option_text' => $optionText,
                        'is_correct' => $label === $answer,
                        'order' => $idx + 1,
                    ]);
                }

                $test->questions()->attach($question->id, ['order' => ++$order]);
            }
        }
    }
}
