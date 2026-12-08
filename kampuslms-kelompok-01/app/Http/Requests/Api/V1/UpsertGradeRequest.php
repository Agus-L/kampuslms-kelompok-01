<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpsertGradeRequest — Validasi penilaian submission oleh dosen.
 *
 * Kontrak: score, feedback — upsert, aman dipanggil berulang
 */
class UpsertGradeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'dosen';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $submission = $this->route('submission');
        $maxScore = $submission?->assignment?->max_score ?? 100;

        return [
            'score' => ['required', 'numeric', 'min:0', "max:{$maxScore}"],
            'feedback' => 'nullable|string|max:2000',
        ];
    }

    /**
     * Pesan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $submission = $this->route('submission');
        $maxScore = $submission?->assignment?->max_score ?? 100;

        return [
            'score.required' => 'Nilai (score) wajib diisi.',
            'score.numeric' => 'Nilai harus berupa angka.',
            'score.min' => 'Nilai minimal adalah 0.',
            'score.max' => "Nilai maksimal adalah {$maxScore}.",
        ];
    }
}
