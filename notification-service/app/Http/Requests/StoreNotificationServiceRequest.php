<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationServiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name' => ['sometimes', 'string', 'max:255'], 'email' => ['sometimes', 'email', 'max:255'], 'amount' => ['sometimes', 'numeric', 'min:0'], 'course_id' => ['sometimes', 'integer'], 'user_id' => ['sometimes', 'integer']]; }
}
