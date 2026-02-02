<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKhotbahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $mode = $this->input('input_mode', 'audio'); // default ke audio untuk backward compatibility

        $rules = [
            'judul' => 'required|string|max:200',
            'id_pengkhotbah' => 'required|exists:pengkhotbahs,id_pengkhotbah',
            'tanggal_khotbah' => 'required|date',
            'input_mode' => 'required|in:audio,manual',
            'estimasi' => 'nullable|integer|min:1|max:1440',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*.id_ayat' => 'nullable|exists:ayat_referensis,id_ayat_referensi',
        ];

        // Mode Audio: audio wajib, transkrip_manual optional
        if ($mode === 'audio') {
            $rules['audio_file'] = [
                'required',
                'file',
                'max:51200', // 50 MB
                new \App\Rules\AudioFileRule(),
            ];
        } 
        // Mode Manual: transkrip_manual wajib, audio optional
        else if ($mode === 'manual') {
            $rules['audio_file'] = 'nullable|file|max:51200';
            $rules['transkrip_manual'] = [
                'required',
                'string',
                'min:200', // minimum 200 karakter
                'max:50000', // maximum 50000 karakter
            ];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul khotbah wajib diisi.',
            'judul.max' => 'Judul tidak boleh lebih dari 200 karakter.',
            'id_pengkhotbah.required' => 'Pengkhotbah wajib dipilih.',
            'id_pengkhotbah.exists' => 'Pengkhotbah yang dipilih tidak valid.',
            'tanggal_khotbah.required' => 'Tanggal khotbah wajib dipilih.',
            'tanggal_khotbah.date' => 'Format tanggal tidak valid.',
            'input_mode.required' => 'Mode input (Audio/Manual) wajib dipilih.',
            'input_mode.in' => 'Mode input harus "audio" atau "manual".',
            'audio_file.required' => 'File audio wajib diunggah untuk mode Audio.',
            'audio_file.file' => 'File audio tidak valid.',
            'audio_file.max' => 'Ukuran file audio tidak boleh lebih dari 50MB.',
            'transkrip_manual.required' => 'Teks transkrip wajib diisi untuk mode Manual.',
            'transkrip_manual.min' => 'Teks transkrip minimal 200 karakter.',
            'transkrip_manual.max' => 'Teks transkrip tidak boleh lebih dari 50.000 karakter.',
            'estimasi.integer' => 'Estimasi harus berupa angka.',
            'estimasi.min' => 'Estimasi minimal 1 menit.',
            'estimasi.max' => 'Estimasi maksimal 1440 menit (24 jam).',
        ];
    }
}
