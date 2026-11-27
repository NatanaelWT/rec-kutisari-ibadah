<?php

namespace App\Http\Requests\WorshipServiceSchedules;

use App\Services\Auth\CurrentUserContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DeleteWorshipServiceScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(CurrentUserContext::class)->canAccessWorship();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'month' => normalize_month_value((string) ($this->route('month') ?? $this->input('month', date('Y-m')))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ];
    }

    public function scheduleMonth(): string
    {
        return (string) $this->input('month', date('Y-m'));
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(redirect()->route('auth.login'));
    }
}
