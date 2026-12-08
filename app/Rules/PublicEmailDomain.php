<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Require a plausible public domain suffix without depending on DNS availability. */
class PublicEmailDomain implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) === false) {
            $fail(__('core.errors.email_public_domain'));

            return;
        }

        $at = strrpos($value, '@');
        $domain = $at === false ? '' : substr($value, $at + 1);

        if (preg_match('/\.(?:\p{L}{2,63}|xn--[a-z0-9-]{2,59})$/iuD', $domain) !== 1) {
            $fail(__('core.errors.email_public_domain'));
        }
    }
}
