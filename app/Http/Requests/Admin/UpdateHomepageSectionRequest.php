<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomepageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole('super_admin', 'editor') ?? false;
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'heading' => ['nullable', 'string', 'max:255'],
            'heading_level' => ['required', Rule::in(['h1', 'h2', 'h3', 'h4', 'h5', 'h6'])],
            'body' => ['nullable', 'string', 'max:50000'],
            'button_label' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048', $this->safeUrlRule()],
            'secondary_button_label' => ['nullable', 'string', 'max:100'],
            'secondary_button_url' => ['nullable', 'string', 'max:2048', $this->safeUrlRule()],
            'is_visible' => ['sometimes', 'boolean'],
        ];
    }

    private function safeUrlRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            if (preg_match('/[\x00-\x20\\\\]/', $value) || str_starts_with($value, '//')) {
                $fail('The '.$attribute.' must be a safe web URL or site-relative path.');

                return;
            }

            if (str_starts_with($value, '/') || str_starts_with($value, '#')) {
                return;
            }

            $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
            if (! in_array($scheme, ['http', 'https', 'mailto'], true)) {
                $fail('The '.$attribute.' must use http, https, mailto, or a site-relative URL.');
            } elseif (in_array($scheme, ['http', 'https'], true) && filter_var($value, FILTER_VALIDATE_URL) === false) {
                $fail('The '.$attribute.' must be a valid URL.');
            } elseif ($scheme === 'mailto' && filter_var(substr($value, 7), FILTER_VALIDATE_EMAIL) === false) {
                $fail('The '.$attribute.' must contain a valid email address.');
            }
        };
    }
}
