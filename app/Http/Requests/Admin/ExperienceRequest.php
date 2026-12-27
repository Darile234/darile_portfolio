<?php

namespace App\Http\Requests\Admin;

use App\Support\Uploads;
use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'organization' => ['required', 'string', 'max:150'],
            'job_title' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'employment_type' => ['nullable', 'string', 'max:40'],
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'is_current' => ['boolean'],
            'end_date' => ['nullable', 'required_unless:is_current,1', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:3000'],
            'responsibilities' => ['nullable', 'string', 'max:6000'],
            'achievements' => ['nullable', 'string', 'max:6000'],
            'is_visible' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['end_date.required_unless' => 'Enter an end date, or tick “I currently work here”.'];
    }

    /** @return array<string, mixed> */
    public function experienceData(): array
    {
        $data = $this->validated();
        $data['responsibilities'] = Uploads::lines($data['responsibilities'] ?? null) ?: null;
        $data['achievements'] = Uploads::lines($data['achievements'] ?? null) ?: null;
        $data['end_date'] = $this->boolean('is_current') ? null : ($data['end_date'] ?? null);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
