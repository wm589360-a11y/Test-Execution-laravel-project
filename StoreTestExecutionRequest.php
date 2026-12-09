<?php

namespace App\Http\Requests;

use App\Enums\ExecutionPriority;
use App\Enums\ExecutionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTestExecutionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'test_case_id' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'module' => ['nullable', 'string', 'max:100'],
            'environment' => ['required', 'string', 'max:50'],
            'build_version' => ['nullable', 'string', 'max:50'],
            'priority' => ['required', Rule::enum(ExecutionPriority::class)],
            'status' => ['required', Rule::enum(ExecutionStatus::class)],
            'executed_by' => ['nullable', 'string', 'max:100'],
            'executed_at' => ['nullable', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'steps' => ['nullable', 'string', 'max:5000'],
            'expected_result' => ['nullable', 'string', 'max:5000'],
            'actual_result' => ['nullable', 'string', 'max:5000'],
            'remarks' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'test_case_id' => 'test case ID',
            'executed_at' => 'execution date',
            'duration_minutes' => 'duration',
        ];
    }
}
