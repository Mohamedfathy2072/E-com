<?php

namespace Modules\SupportTicket\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SupportTicket\App\Rules\EmailRule;

class SupportTicketRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'issue_type' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'contact_methods' => 'required|array',
            'contact_methods.phone' => 'required|boolean',
            'contact_methods.email' => 'required|boolean',
            'email' => ['nullable', 'required_if:contact_methods.email,true', 'string', 'max:255', new EmailRule],
            'phone' => 'nullable|required_if:contact_methods.phone,true|numeric|digits_between:8,16',
            'order_number' => 'required|string|max:200',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|max:2048|mimes:jpg,jpeg,png,pdf',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->contact_methods['email'] && !$this->contact_methods['phone']) {
                $validator->errors()->add('contact_methods', 'Please select at least one contact method.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'email.required_if' => 'The email field is required.',
            'phone.required_if' => 'The phone field is required.',
        ];
    }
}
