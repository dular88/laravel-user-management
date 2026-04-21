<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    /**
     * Default authorization
     */
    public function authorize(): bool
    {
        // ✅ Default: allow authenticated users
        return auth()->check();
    }
}