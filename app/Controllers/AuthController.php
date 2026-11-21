<?php
// app/Controllers/AuthController.php -- register, login, logout

class AuthController {
    private User $users;

    public function __construct() {
        $this->users = new User();
    }

    public function showRegister(): void {
        if (is_logged_in()) {
            redirect('dashboard');
        }
        render('auth/register', ['errors' => [], 'old' => []], 'Register');
    }

    public function register(): void {
        $input  = $_POST;
        $errors = UserValidator::validateRegistration($input, $this->users);

        if ($errors) {
            // Show the form again with the old values and the errors (Day 7)
            unset($input['password'], $input['password_confirm']);
            render('auth/register', ['errors' => $errors, 'old' => $input], 'Register');
            return;
        }

        $phone = preg_replace('/\s+/', '', $input['phone'] ?? '');
        try {
            $this->users->create(
                trim($input['username']),
                strtolower(trim($input['email'])),
                $phone !== '' ? $phone : null,
                password_hash($input['password'], PASSWORD_DEFAULT)
            );
        } catch (PDOException $e) {
            // The UNIQUE constraints in the database are the last line of defence
            if ($e->getCode() === '23000') {
                $errors['email'] = 'This username or email is already registered.';
                unset($input['password'], $input['password_confirm']);
                render('auth/register', ['errors' => $errors, 'old' => $input], 'Register');
                return;
            }
            throw $e;
        }

        flash_set('success', 'Account created. You can now log in.');
        redirect('login');
    }

    public function showLogin(): void {
        if (is_logged_in()) {
            redirect('dashboard');
        }
        render('auth/login', ['errors' => [], 'old' => []], 'Login');
    }

    public function login(): void {
        $input  = $_POST;
        $errors = UserValidator::validateLogin($input);

        if (!$errors) {
            $user = $this->users->findByEmail(strtolower(trim($input['email'])));
            // Same message for "no such user" and "wrong password"
            if (!$user || !password_verify($input['password'], $user['password_hash'])) {
                $errors['login'] = 'Invalid email or password.';
            }
        }

        if ($errors) {
            unset($input['password']);
            render('auth/login', ['errors' => $errors, 'old' => $input], 'Login');
            return;
        }

        login_user($user);
        flash_set('success', 'Welcome back, ' . $user['username'] . '!');
        redirect('dashboard');
    }

    public function logout(): void {
        logout_user();
        flash_set('success', 'You have been logged out.');
        redirect('login');
    }
}
