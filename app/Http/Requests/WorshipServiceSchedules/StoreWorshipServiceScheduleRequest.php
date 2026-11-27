<?php

namespace App\Http\Requests\WorshipServiceSchedules;

use App\Services\Auth\CurrentUserContext;
use App\Services\WorshipServiceSchedules\WorshipServiceScheduleNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreWorshipServiceScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(CurrentUserContext::class)->canAccessWorship();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'month' => normalize_month_value((string) $this->input('month', date('Y-m'))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'update_note' => ['nullable', 'string'],
            'row_labels' => ['nullable', 'array'],
            'assignments' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function scheduleRecord(): array
    {
        return app(WorshipServiceScheduleNormalizer::class)->fromRequestInput(
            (string) $this->input('month', date('Y-m')),
            (string) $this->input('update_note', ''),
            is_array($this->input('row_labels')) ? $this->input('row_labels') : [],
            is_array($this->input('assignments')) ? $this->input('assignments') : [],
        );
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(redirect()->route('auth.login'));
    }
}
