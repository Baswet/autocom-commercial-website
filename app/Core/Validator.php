<?php
declare(strict_types=1);

namespace App\Core;

/** Small server-side validator. Rules: required, max:N, min:N, email, phone, url, in:a,b, numeric, int */
final class Validator
{
    public array $errors = [];
    public array $clean = [];

    public function __construct(private array $input, array $rules, array $labels = [])
    {
        foreach ($rules as $field => $ruleStr) {
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $raw = $input[$field] ?? '';
            $value = is_string($raw) ? trim(str_replace("\0", '', $raw)) : '';
            $rules = explode('|', $ruleStr);
            if ($value === '') {
                if (in_array('required', $rules, true)) {
                    $this->errors[$field] = "$label is required.";
                }
                $this->clean[$field] = null;
                continue;
            }
            foreach ($rules as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                $err = match ($name) {
                    'max' => mb_strlen($value) > (int) $arg ? "$label must be at most $arg characters." : null,
                    'min' => mb_strlen($value) < (int) $arg ? "$label must be at least $arg characters." : null,
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "Enter a valid email address.",
                    'phone' => preg_match('/^\+?[0-9 ()-]{9,20}$/', $value) && strlen(preg_replace('/\D/', '', $value)) >= 9 ? null : "Enter a valid phone number, e.g. 0712 345 678.",
                    'url' => (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value)) ? null : "$label must be a full https:// link.",
                    'in' => in_array($value, explode(',', (string) $arg), true) ? null : "Choose a valid $label.",
                    'numeric' => is_numeric($value) && (float) $value >= 0 ? null : "$label must be a positive number.",
                    'int' => filter_var($value, FILTER_VALIDATE_INT) !== false ? null : "$label must be a whole number.",
                    default => null,
                };
                if ($err) {
                    $this->errors[$field] = $err;
                    break;
                }
            }
            $this->clean[$field] = $value;
        }
    }

    public function fails(): bool
    {
        return (bool) $this->errors;
    }

    public function flashBack(): void
    {
        $_SESSION['_errors'] = $this->errors;
        $_SESSION['_old'] = array_map(fn ($v) => is_string($v) ? $v : '', $this->input);
        unset($_SESSION['_old']['_csrf'], $_SESSION['_old']['password']);
    }
}
