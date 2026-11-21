<?php
// app/Models/User.php -- data access for the users table (prepared statements only)

class User {
    public function findByEmail(string $email): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    // Never returns the password hash
    public function findById(int $id): ?array {
        $stmt = db()->prepare('SELECT user_id, username, email, phone, role, created_at FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // $excludeId lets an edit keep its own value (Day 7 pattern)
    public function emailExists(string $email, ?int $excludeId = null): bool {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE email = :email AND user_id <> :exclude');
        $stmt->execute([':email' => $email, ':exclude' => $excludeId ?? 0]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function usernameExists(string $username, ?int $excludeId = null): bool {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE username = :username AND user_id <> :exclude');
        $stmt->execute([':username' => $username, ':exclude' => $excludeId ?? 0]);
        return (int)$stmt->fetchColumn() > 0;
    }

    // Public registration: new accounts are ALWAYS clients.
    public function create(string $username, string $email, ?string $phone, string $passwordHash): int {
        return $this->createWithRole($username, $email, $phone, $passwordHash, 'client');
    }

    // Used by the admin user form only
    public function createWithRole(string $username, string $email, ?string $phone, string $passwordHash, string $role): int {
        $stmt = db()->prepare(
            'INSERT INTO users (username, email, phone, password_hash, role)
             VALUES (:username, :email, :phone, :hash, :role)'
        );
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':phone'    => $phone,
            ':hash'     => $passwordHash,
            ':role'     => $role,
        ]);
        return (int)db()->lastInsertId();
    }

    // List with optional filters: q (username, email, phone) and role
    public function all(array $filters = []): array {
        $sql = 'SELECT u.user_id, u.username, u.email, u.phone, u.role, u.created_at,
                       (SELECT COUNT(*) FROM appointments a WHERE a.user_id = u.user_id) AS appointment_count
                FROM users u';
        $where = [];
        $params = [];
        if (($filters['q'] ?? '') !== '') {
            $where[] = '(u.username LIKE :q1 OR u.email LIKE :q2 OR u.phone LIKE :q3)';
            $params[':q1'] = $params[':q2'] = $params[':q3'] = '%' . $filters['q'] . '%';
        }
        if (($filters['role'] ?? '') !== '') {
            $where[] = 'u.role = :role';
            $params[':role'] = $filters['role'];
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY u.created_at DESC, u.user_id DESC LIMIT 200';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countByRole(string $role): int {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
        $stmt->execute([':role' => $role]);
        return (int)$stmt->fetchColumn();
    }

    public function appointmentCount(int $id): int {
        $stmt = db()->prepare('SELECT COUNT(*) FROM appointments WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn();
    }

    // $newHash = null means "keep the current password"
    public function update(int $id, array $data, ?string $newHash = null): void {
        $sql = 'UPDATE users SET username = :username, email = :email, phone = :phone, role = :role';
        $params = [
            ':username' => $data['username'],
            ':email'    => $data['email'],
            ':phone'    => $data['phone'],
            ':role'     => $data['role'],
            ':id'       => $id,
        ];
        if ($newHash !== null) {
            $sql .= ', password_hash = :hash';
            $params[':hash'] = $newHash;
        }
        $sql .= ' WHERE user_id = :id';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
    }

    // Throws PDOException (code 23000) if the user still has appointments
    public function delete(int $id): int {
        $stmt = db()->prepare('DELETE FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}
