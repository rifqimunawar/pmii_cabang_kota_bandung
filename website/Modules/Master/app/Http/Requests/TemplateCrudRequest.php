<?php
namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateCrudRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'title wajib diisi.',
            'title.string'   => 'title harus berisi huruf.',
            'title.min'      => 'title minimal 5 karakter.',
            'title.max'      => 'title maksimal 255 karakter.',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
