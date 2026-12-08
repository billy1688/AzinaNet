<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Rules\PublicEmailDomain;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->boolean('roles_present') && ! $this->exists('roles')) {
            $this->merge(['roles' => []]);
        }
    }

    public function authorize(): bool
    {
        return ! $this->exists('roles') || $this->user()?->hasRole('admin') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $target = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', new PublicEmailDomain, 'max:255', Rule::unique('users')->ignore($target instanceof User ? $target->id : null)],
            'password' => [$this->isMethod('POST') ? 'required' : 'nullable', 'confirmed', Password::defaults()],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['required', 'string', 'distinct', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ];
    }
}
