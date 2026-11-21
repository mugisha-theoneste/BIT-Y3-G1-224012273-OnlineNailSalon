<?php
// app/Services/TechnicianValidator.php

class TechnicianValidator {
    public static function validate(array $input): array {
        $errors = [];

        $name = trim($input['full_name'] ?? '');
        if ($name === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (text_length($name) < 2 || text_length($name) > 100) {
            $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
        }

        $phone = clean_phone($input['phone'] ?? '');
        if ($phone !== '' && !is_valid_phone($phone)) {
            $errors['phone'] = 'Enter a valid phone number (9 to 15 digits).';
        }

        if (text_length(trim($input['specialization'] ?? '')) > 100) {
            $errors['specialization'] = 'Specialization must be 100 characters or fewer.';
        }

        return $errors;
    }

    // Clean values ready for the database
    public static function clean(array $input): array {
        $phone = clean_phone($input['phone'] ?? '');
        $spec  = trim($input['specialization'] ?? '');
        return [
            'full_name'      => trim($input['full_name'] ?? ''),
            'phone'          => $phone !== '' ? $phone : null,
            'specialization' => $spec !== '' ? $spec : null,
        ];
    }
}
