<?php
// app/Models/Service.php -- data access for the services table (full CRUD)

class Service {
    public function count(): int {
        return (int)db()->query('SELECT COUNT(*) FROM services')->fetchColumn();
    }

    public function all(): array {
        $stmt = db()->query(
            'SELECT s.*,
                    (SELECT COUNT(*) FROM appointments a WHERE a.service_id = s.service_id) AS appointment_count
             FROM services s
             ORDER BY s.name'
        );
        return $stmt->fetchAll();
    }

    // Public price list / live search: services whose name contains the text
    public function search(string $text = ''): array {
        $sql = 'SELECT service_id, name, price, duration_minutes FROM services';
        $params = [];
        if ($text !== '') {
            $sql .= ' WHERE name LIKE :q';
            $params[':q'] = '%' . addcslashes($text, '%_\\') . '%';   // treat % and _ as normal characters
        }
        $sql .= ' ORDER BY name LIMIT 50';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM services WHERE service_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Is this service name already used by another service? (Day 7: exclude the current id)
    public function nameExists(string $name, ?int $excludeId = null): bool {
        $stmt = db()->prepare('SELECT COUNT(*) FROM services WHERE name = :name AND service_id <> :exclude');
        $stmt->execute([':name' => $name, ':exclude' => $excludeId ?? 0]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int {
        $stmt = db()->prepare(
            'INSERT INTO services (name, price, duration_minutes)
             VALUES (:name, :price, :duration)'
        );
        $stmt->execute([
            ':name'     => $data['name'],
            ':price'    => $data['price'],
            ':duration' => $data['duration_minutes'],
        ]);
        return (int)db()->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $stmt = db()->prepare(
            'UPDATE services SET name = :name, price = :price, duration_minutes = :duration
             WHERE service_id = :id'
        );
        $stmt->execute([
            ':name'     => $data['name'],
            ':price'    => $data['price'],
            ':duration' => $data['duration_minutes'],
            ':id'       => $id,
        ]);
    }

    // Returns deleted rows. Throws PDOException (code 23000) if appointments use this service.
    public function delete(int $id): int {
        $stmt = db()->prepare('DELETE FROM services WHERE service_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}
