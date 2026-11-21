<?php
// app/Services/UserValidator.php -- reusable validation rules (Day 8: validator service)
// Returns an array of errors keyed by field name. Empty array = valid.

class UserValidator {
    public static function validateRegistration(array $input, User $users): array {
        $errors = [];

        $username = trim($input['username'] ?? '');
        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
            $errors['username'] = 'Username must be 3-30 characters: letters, numbers or underscore.';
        } elseif ($users->usernameExists($username)) {
            $errors['username'] = 'This username is already taken.';
        }

        $email = strtolower(trim($input['email'] ?? ''));
        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif ($users->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }

        $phone = preg_replace('/\s+/', '', $input['phone'] ?? '');
        if ($phone !== '' && !preg_match('/^\+?[0-9]{9,15}$/', $phone)) {
            $errors['phone'] = 'Enter a valid phone number (9 to 15 digits).';
        }

        $password = (string)($input['password'] ?? '');
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Password must be between 8 and 72 characters.';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password must contain at least one letter and one number.';
        }

        if (($input['password_confirm'] ?? '') !== $password) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        return $errors;
    }

    // Admin create/edit form. $excludeId = the user being edited (null when creating).
    // On edit the password is optional: blank means "keep the current password".
    public static function validateAdminForm(array $input, User $users, ?int $excludeId = null): array {
        $errors = [];

        $username = trim($input['username'] ?? '');
        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
            $errors['username'] = 'Username must be 3-30 characters: letters, numbers or underscore.';
        } elseif ($users->usernameExists($username, $excludeId)) {
            $errors['username'] = 'This username is already taken.';
        }

        $email = strtolower(trim($input['email'] ?? ''));
        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif ($users->emailExists($email, $excludeId)) {
            $errors['email'] = 'This email is already registered.';
        }

        $phone = clean_phone($input['phone'] ?? '');
        if ($phone !== '' && !is_valid_phone($phone)) {
            $errors['phone'] = 'Enter a valid phone number (9 to 15 digits).';
        }

        if (!in_array($input['role'] ?? '', ['client', 'admin'], true)) {
            $errors['role'] = 'Choose a valid role.';
        }

        $password = (string)($input['password'] ?? '');
        if ($password === '' && $excludeId === null) {
            $errors['password'] = 'Password is required.';
        } elseif ($password !== '') {
            if (strlen($password) < 8 || strlen($password) > 72) {
                $errors['password'] = 'Password must be between 8 and 72 characters.';
            } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $errors['password'] = 'Password must contain at least one letter and one number.';
            }
        }

        return $errors;
    }

    public static function validateLogin(array $input): array {
        $errors = [];
        if (!filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if (($input['password'] ?? '') === '') {
            $errors['password'] = 'Password is required.';
        }
        return $errors;
    }
}
