<?php

namespace App\Http\Requests;

use Attribute;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateCompanySettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string' ],
            'phone' => ['nullable', 'string', 'max:30'],
            'npwp' => ['nullable', 'string', 'max:50'],
            'footer_none' => ['nullable', 'string'],
        ];
    }

    #[Override]
    public function attributes()
    {
        return [
            'name' => 'Nama Perusahaan',
            'address' => 'Alamat Lengkap',
            'phone' => 'Nomor Telepon / WA',
            'npwp' => 'NPWP',
            'footer_note' => 'Catatan Kaki Faktur',
        ];
    }
}
