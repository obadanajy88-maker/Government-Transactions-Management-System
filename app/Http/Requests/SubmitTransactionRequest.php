<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'citizen';
    }

    public function rules(): array
    {
        return [
            'service_id' => [
                'required',
                Rule::exists(Service::class, 'id')
                    ->where('is_active', true)
                    ->whereNotIn('name', [Service::PASSPORT_NAME, Service::VEHICLE_TRANSFER_NAME]),
            ],
            'notes' => ['nullable', 'string'],
            'attachments' => ['required', 'array', 'max:3'],
            'attachments.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],

        ];
    }

    public function attributes(): array
    {
        return [
            'service_id' => 'نوع الخدمة',
            'notes' => 'الملاحظات',
            'attachments' => 'المرفقات',
        ];
    }
}
