<?php
// app/Services/ServiceValidator.php

class ServiceValidator {
    public static function validate(array $input, Service $services, ?int $excludeId = null): array {
        $errors = [];

        $name = trim($input['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Service name is required.';
        } elseif (text_length($name) < 2 || text_length($name) > 100) {
            $errors['name'] = 'Service name must be between 2 and 100 characters.';
        } elseif ($services->nameExists($name, $excludeId)) {
            $errors['name'] = 'A service with this name already exists.';
        }

        $price = trim((string)($input['price'] ?? ''));
        if ($price === '') {
            $errors['price'] = 'Price is required.';
        } elseif (!is_numeric($price) || (float)$price < 0 || (float)$price > 9999999.99) {
            $errors['price'] = 'Price must be a number between 0 and 9,999,999.99.';
        }

        $duration = filter_var($input['duration_minutes'] ?? '', FILTER_VALIDATE_INT,
                               ['options' => ['min_range' => 5, 'max_range' => 480]]);
        if (trim((string)($input['duration_minutes'] ?? '')) === '') {
            $errors['duration_minutes'] = 'Duration is required.';
        } elseif ($duration === false) {
            $errors['duration_minutes'] = 'Duration must be a whole number between 5 and 480 minutes.';
        }

        return $errors;
    }

    public static function clean(array $input): array {
        return [
            'name'             => trim($input['name'] ?? ''),
            'price'            => round((float)$input['price'], 2),
            'duration_minutes' => (int)$input['duration_minutes'],
        ];
    }
}
