<?php
declare(strict_types=1);

namespace Reprolog\Services;

/**
 * Validates scientific experiment inputs and configuration payloads.
 */
class ValidationService
{
    public static function validateExperiment(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        // Title validation
        $title = trim($data['title'] ?? '');
        if ($title === '') {
            $errors['title'] = 'Experiment title is mandatory.';
        } elseif (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
            $errors['title'] = 'Title must be between 3 and 255 characters.';
        }

        // Domain validation
        $domain = trim($data['domain'] ?? '');
        $allowedDomains = app_config('domains', []);
        if ($domain === '') {
            $errors['domain'] = 'Scientific domain/category is required.';
        } elseif (!empty($allowedDomains) && !in_array($domain, $allowedDomains, true)) {
            $errors['domain'] = 'Selected domain is not recognized.';
        }

        // Status validation
        $status = trim($data['status'] ?? 'draft');
        $allowedStatuses = array_keys(app_config('statuses', []));
        if (!in_array($status, $allowedStatuses, true)) {
            $errors['status'] = 'Invalid experiment status selected.';
        }

        // Validate JSON fields if passed as strings
        if (isset($data['computational_config']) && is_string($data['computational_config']) && trim($data['computational_config']) !== '') {
            json_decode($data['computational_config']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $errors['computational_config'] = 'Computational configuration must be valid JSON: ' . json_last_error_msg();
            }
        }

        if (isset($data['parameters']) && is_string($data['parameters']) && trim($data['parameters']) !== '') {
            $decoded = json_decode($data['parameters'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $errors['parameters'] = 'Parameters matrix must be valid JSON: ' . json_last_error_msg();
            } elseif (!is_array($decoded)) {
                $errors['parameters'] = 'Parameters matrix must be a JSON array or object.';
            }
        }

        if (isset($data['numerical_observations']) && is_string($data['numerical_observations']) && trim($data['numerical_observations']) !== '') {
            $decoded = json_decode($data['numerical_observations'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $errors['numerical_observations'] = 'Numerical observations must be valid JSON: ' . json_last_error_msg();
            }
        }

        return $errors;
    }
}
