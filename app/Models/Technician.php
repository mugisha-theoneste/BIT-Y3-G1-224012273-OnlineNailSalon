<?php
// app/Models/Technician.php -- data access for the technicians table (full CRUD)

class Technician {
    public function count(): int {
        return (int)db()->query('SELECT COUNT(*) FROM technicians')->fetchColumn();
    }

    // All technicians, optionally filtered by a search word
    public function all(string $search = ''): array {
        $sql = 'SELECT t.*,
                       (SELECT COUNT(*) FROM appointments a WHERE a.tech_id = t.tech_id) AS appointment_count
                FROM technicians t';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE t.full_name LIKE :s1 OR t.specialization LIKE :s2 OR t.phone LIKE :s3';
            $params = [':s1' => "%$search%", ':s2' => "%$search%", ':s3' => "%$search%"];
        }
        $sql .= ' ORDER BY t.full_name';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM technicians WHERE tech_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $stmt = db()->prepare(
            'INSERT INTO technicians (full_name, phone, specialization)
             VALUES (:full_name, :phone, :specialization)'
        );
        $stmt->execute([
            ':full_name'      => $data['full_name'],
            ':phone'          => $data['phone'],
            ':specialization' => $data['specialization'],
        ]);
        return (int)db()->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $stmt = db()->prepare(
            'UPDATE technicians
             SET full_name = :full_name, phone = :phone, specialization = :specialization
             WHERE tech_id = :id'
        );
        $stmt->execute([
            ':full_name'      => $data['full_name'],
            ':phone'          => $data['phone'],
            ':specialization' => $data['specialization'],
            ':id'             => $id,
        ]);
    }

    // Returns the number of deleted rows (0 = not found).
    // Throws PDOException (code 23000) if appointments still use this technician.
    public function delete(int $id): int {
        $stmt = db()->prepare('DELETE FROM technicians WHERE tech_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}
