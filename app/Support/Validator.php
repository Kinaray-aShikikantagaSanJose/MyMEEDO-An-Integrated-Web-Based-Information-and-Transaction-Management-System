<?php

declare(strict_types=1);

namespace MyMEEDO\Support;

final class Validator
{
    /**
     * @param array<string, mixed> $input
     * @param array<string, array<string, mixed>> $rules
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    public static function validate(array $input, array $rules): array
    {
        $data = [];
        $errors = [];

        foreach ($rules as $field => $rule) {
            $label = (string) ($rule['label'] ?? ucfirst(str_replace('_', ' ', $field)));
            $raw = $input[$field] ?? null;

            if (is_array($raw)) {
                $cleaned = array_values(array_filter(array_map(
                    static fn ($item): string => trim((string) $item),
                    $raw
                ), static fn (string $s): bool => $s !== ''));
                $value = implode(', ', $cleaned);
            } else {
                $value = trim((string) $raw);
            }

            $required = (bool) ($rule['required'] ?? false);
            if ($value === '') {
                if ($required) {
                    $errors[$field] = "{$label} is required.";
                } else {
                    $data[$field] = '';
                }
                continue;
            }

            $type = (string) ($rule['type'] ?? 'string');

            if ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "Please enter a valid {$label}.";
                continue;
            }

            if ($type === 'phone' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $value)) {
                $errors[$field] = "Please enter a valid {$label} (e.g., 09171234567).";
                continue;
            }

            if ($type === 'int') {
                if (!preg_match('/^\d+$/', $value)) {
                    $errors[$field] = "{$label} must be a valid whole number.";
                    continue;
                }
                $intVal = (int) $value;
                if (isset($rule['min']) && $intVal < (int) $rule['min']) {
                    $errors[$field] = "{$label} must be at least {$rule['min']}.";
                    continue;
                }
                if (isset($rule['max']) && $intVal > (int) $rule['max']) {
                    $errors[$field] = "{$label} must not exceed {$rule['max']}.";
                    continue;
                }
                $data[$field] = $intVal;
                continue;
            }

            if ($type === 'date') {
                $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $value);
                if (!$dt || $dt->format('Y-m-d') !== $value) {
                    $errors[$field] = "{$label} must be a valid date (YYYY-MM-DD).";
                    continue;
                }
                if (!empty($rule['min_today'])) {
                    $today = new \DateTimeImmutable('today');
                    if ($dt < $today) {
                        $errors[$field] = "{$label} cannot be in the past.";
                        continue;
                    }
                }
                $data[$field] = $value;
                continue;
            }

            if ($type === 'time') {
                if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value)) {
                    $errors[$field] = "{$label} must be a valid time (HH:MM).";
                    continue;
                }
                $data[$field] = $value;
                continue;
            }

            if (isset($rule['in']) && is_array($rule['in']) && !in_array($value, $rule['in'], true)) {
                $errors[$field] = "Please select a valid option for {$label}.";
                continue;
            }

            $len = mb_strlen($value, 'UTF-8');
            if (isset($rule['min_len']) && $len < (int) $rule['min_len']) {
                $errors[$field] = "{$label} must be at least {$rule['min_len']} characters.";
                continue;
            }
            if (isset($rule['max_len']) && $len > (int) $rule['max_len']) {
                $errors[$field] = "{$label} must not exceed {$rule['max_len']} characters.";
                continue;
            }

            $data[$field] = $value;
        }

        return ['data' => $data, 'errors' => $errors];
    }
}
