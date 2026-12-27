<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'qualification' => ['required', 'string', 'max:150'],
            // An entry cannot be shown publicly without its institution.
            'institution' => ['nullable', 'required_if:is_visible,1', 'string', 'max:150'],
            'field_of_study' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'start_date' => ['nullable', 'date'],
            'is_current' => ['boolean'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'grade' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_visible' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['institution.required_if' => 'Add the institution before making this entry visible.'];
    }

    /** @return array<string, mixed> */
    public function educationData(): array
    {
        $data = $this->validated();
        $data['end_date'] = $this->boolean('is_current') ? null : ($data['end_date'] ?? null);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
