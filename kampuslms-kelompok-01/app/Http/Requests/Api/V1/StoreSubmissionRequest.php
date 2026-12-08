<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreSubmissionRequest — Validasi upload submission tugas oleh mahasiswa.
 *
 * Kontrak: multipart, file
 */
class StoreSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $assignment = $this->route('assignment');

        if (! $assignment) {
            return false;
        }

        $assignment->load('course');

        return $user && $user->role === 'mahasiswa' &&
               $assignment->status === 'published' &&
               $assignment->course->students()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'note' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Pesan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Berkas tugas wajib diunggah.',
            'file.file' => 'Berkas harus berupa file yang valid.',
            'file.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran berkas tidak boleh melebihi 5MB.',
        ];
    }
}
