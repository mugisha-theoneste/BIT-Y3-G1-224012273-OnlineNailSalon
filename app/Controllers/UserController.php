<?php
// app/Controllers/UserController.php -- admin only: list, view, create, edit, delete users

class UserController {
    private User $users;

    public function __construct() {
        $this->users = new User();
    }

    public function index(): void {
        require_admin();
        $role = $_GET['role'] ?? '';
        $filters = [
            'q'    => trim($_GET['q'] ?? ''),
            'role' => in_array($role, ['client', 'admin'], true) ? $role : '',
        ];
        render('users/index', [
            'users'   => $this->users->all($filters),
            'filters' => $filters,
            'myId'    => current_user()['user_id'],
        ], 'Users');
    }

    public function show(): void {
        require_admin();
        $id   = request_id($_GET, 'id');
        $user = $id !== null ? $this->users->findById($id) : null;
        if (!$user) {
            not_found('User not found.');
        }
        render('users/show', [
            'u'                => $user,
            'appointmentCount' => $this->users->appointmentCount($id),
            'isSelf'           => $id === current_user()['user_id'],
        ], 'User: ' . $user['username']);
    }

    public function form(): void {
        require_admin();
        $id  = request_id($_GET, 'id');
        $old = ['role' => 'client'];
        if ($id !== null) {
            $old = $this->users->findById($id) ?? not_found('User not found.');
        }
        $this->renderForm($id, $old, []);
    }

    public function store(): void {
        require_admin();
        $input  = $_POST;
        $errors = UserValidator::validateAdminForm($input, $this->users);
        if ($errors) {
            unset($input['password']);
            $this->renderForm(null, $input, $errors);
            return;
        }
        $phone = clean_phone($input['phone'] ?? '');
        try {
            $this->users->createWithRole(
                trim($input['username']),
                strtolower(trim($input['email'])),
                $phone !== '' ? $phone : null,
                password_hash($input['password'], PASSWORD_DEFAULT),
                $input['role']
            );
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            unset($input['password']);
            $this->renderForm(null, $input, ['email' => 'This username or email is already registered.']);
            return;
        }
        flash_set('success', 'User created.');
        redirect('users');
    }

    public function update(): void {
        require_admin();
        $id       = request_id($_POST, 'id');
        $existing = $id !== null ? $this->users->findById($id) : null;
        if (!$existing) {
            not_found('User not found.');
        }

        $input = $_POST;
        $isSelf = $id === current_user()['user_id'];
        if ($isSelf) {
            $input['role'] = $existing['role'];      // an admin cannot change their own role (no lock-out)
        }

        $errors = UserValidator::validateAdminForm($input, $this->users, $id);
        if ($errors) {
            unset($input['password']);
            $this->renderForm($id, $input, $errors);
            return;
        }

        $phone = clean_phone($input['phone'] ?? '');
        $newHash = ($input['password'] ?? '') !== '' ? password_hash($input['password'], PASSWORD_DEFAULT) : null;
        try {
            $this->users->update($id, [
                'username' => trim($input['username']),
                'email'    => strtolower(trim($input['email'])),
                'phone'    => $phone !== '' ? $phone : null,
                'role'     => $input['role'],
            ], $newHash);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            unset($input['password']);
            $this->renderForm($id, $input, ['email' => 'This username or email is already registered.']);
            return;
        }
        flash_set('success', 'User updated.');
        redirect('users');
    }

    public function delete(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null) {
            not_found('User not found.');
        }
        if ($id === current_user()['user_id']) {
            flash_set('error', 'You cannot delete your own account.');
            redirect('users');
        }
        try {
            $deleted = $this->users->delete($id);
            flash_set($deleted ? 'success' : 'error', $deleted ? 'User deleted.' : 'User not found.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash_set('error', 'This user cannot be deleted because they have appointments.');
        }
        redirect('users');
    }

    private function renderForm(?int $id, array $old, array $errors): void {
        render('users/form', [
            'id'     => $id,
            'old'    => $old,
            'errors' => $errors,
            'isSelf' => $id !== null && $id === current_user()['user_id'],
        ], $id ? 'Edit user' : 'Add user');
    }
}
