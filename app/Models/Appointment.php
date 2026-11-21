<?php
// app/Models/Appointment.php -- data access for the appointments table

class Appointment {
    const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    // Number of appointments per status. $userId = null means "all users" (admin).
    public function countByStatus(?int $userId = null): array {
        $sql = 'SELECT status, COUNT(*) AS total FROM appointments';
        $params = [];
        if ($userId !== null) {
            $sql .= ' WHERE user_id = :user_id';
            $params[':user_id'] = $userId;
        }
        $sql .= ' GROUP BY status';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        $counts = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int)$row['total'];
        }
        return $counts;
    }

    // Latest appointments with service and technician names
    public function recent(int $limit, ?int $userId = null): array {
        $sql = 'SELECT a.appointment_id, a.client_name, a.appointment_time, a.status,
                       s.name AS service_name, s.price, t.full_name AS technician_name
                FROM appointments a
                INNER JOIN services s    ON a.service_id = s.service_id
                INNER JOIN technicians t ON a.tech_id    = t.tech_id';
        if ($userId !== null) {
            $sql .= ' WHERE a.user_id = :user_id';
        }
        $sql .= ' ORDER BY a.appointment_time DESC LIMIT :limit';

        $stmt = db()->prepare($sql);
        if ($userId !== null) {
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // List with optional filters: status, date (YYYY-MM-DD), q (text search).
    // $userId = null means all appointments (admin); otherwise only that user's.
    public function search(array $filters, ?int $userId = null): array {
        $sql = 'SELECT a.*, s.name AS service_name, s.price, s.duration_minutes,
                       t.full_name AS technician_name, u.username AS booked_by
                FROM appointments a
                INNER JOIN services s    ON a.service_id = s.service_id
                INNER JOIN technicians t ON a.tech_id    = t.tech_id
                INNER JOIN users u       ON a.user_id    = u.user_id';
        $where = [];
        $params = [];

        if ($userId !== null) {
            $where[] = 'a.user_id = :user_id';
            $params[':user_id'] = $userId;
        }
        if (($filters['status'] ?? '') !== '') {
            $where[] = 'a.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (($filters['date'] ?? '') !== '') {
            $where[] = 'DATE(a.appointment_time) = :date';
            $params[':date'] = $filters['date'];
        }
        if (($filters['q'] ?? '') !== '') {
            $where[] = '(a.client_name LIKE :q1 OR s.name LIKE :q2 OR t.full_name LIKE :q3)';
            $params[':q1'] = $params[':q2'] = $params[':q3'] = '%' . $filters['q'] . '%';
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY a.appointment_time DESC LIMIT 200';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // One appointment with all related names (used by the detail page and edit form)
    public function find(int $id): ?array {
        $stmt = db()->prepare(
            'SELECT a.*, s.name AS service_name, s.price, s.duration_minutes,
                    t.full_name AS technician_name, t.phone AS technician_phone, u.username AS booked_by
             FROM appointments a
             INNER JOIN services s    ON a.service_id = s.service_id
             INNER JOIN technicians t ON a.tech_id    = t.tech_id
             INNER JOIN users u       ON a.user_id    = u.user_id
             WHERE a.appointment_id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Is the technician busy between $start and $end? Cancelled appointments do not block.
    // Two appointments overlap when each one starts before the other one ends.
    public function hasOverlap(int $techId, string $start, string $end, ?int $excludeId = null): bool {
        $stmt = db()->prepare(
            "SELECT COUNT(*)
             FROM appointments a
             INNER JOIN services s ON a.service_id = s.service_id
             WHERE a.tech_id = :tech
               AND a.status <> 'cancelled'
               AND a.appointment_id <> :exclude
               AND a.appointment_time < :new_end
               AND DATE_ADD(a.appointment_time, INTERVAL s.duration_minutes MINUTE) > :new_start"
        );
        $stmt->execute([
            ':tech'      => $techId,
            ':exclude'   => $excludeId ?? 0,
            ':new_end'   => $end,
            ':new_start' => $start,
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    // Free start times (as "HH:MM") for one technician on one day, for a service of $duration minutes.
    // A time is free when the service fits inside opening hours and overlaps no active appointment.
    public function freeSlots(int $techId, DateTime $day, int $duration, ?int $excludeId = null): array {
        $stmt = db()->prepare(
            "SELECT a.appointment_time AS start_time,
                    DATE_ADD(a.appointment_time, INTERVAL s.duration_minutes MINUTE) AS end_time
             FROM appointments a
             INNER JOIN services s ON a.service_id = s.service_id
             WHERE a.tech_id = :tech
               AND a.status <> 'cancelled'
               AND a.appointment_id <> :exclude
               AND DATE(a.appointment_time) = :day"
        );
        $stmt->execute([':tech' => $techId, ':exclude' => $excludeId ?? 0, ':day' => $day->format('Y-m-d')]);

        $busy = [];
        foreach ($stmt->fetchAll() as $row) {
            $busy[] = [strtotime($row['start_time']), strtotime($row['end_time'])];
        }

        $slots  = [];
        $cursor = (clone $day)->setTime(SALON_OPEN_HOUR, 0);
        $close  = (clone $day)->setTime(SALON_CLOSE_HOUR, 0)->getTimestamp();
        $now    = time();

        while (true) {
            $start = $cursor->getTimestamp();
            $end   = $start + $duration * 60;
            if ($end > $close) {
                break;                                   // the service would finish after closing
            }
            if ($start > $now) {                          // only future times
                $free = true;
                foreach ($busy as [$busyStart, $busyEnd]) {
                    if ($start < $busyEnd && $end > $busyStart) {
                        $free = false;
                        break;
                    }
                }
                if ($free) {
                    $slots[] = $cursor->format('H:i');
                }
            }
            $cursor->modify('+' . SLOT_MINUTES . ' minutes');
        }
        return $slots;
    }

    public function create(int $userId, array $data): int {
        $stmt = db()->prepare(
            'INSERT INTO appointments (user_id, client_name, client_phone, tech_id, service_id, appointment_time, status)
             VALUES (:user_id, :client_name, :client_phone, :tech_id, :service_id, :appointment_time, :status)'
        );
        $stmt->execute([
            ':user_id'          => $userId,
            ':client_name'      => $data['client_name'],
            ':client_phone'     => $data['client_phone'],
            ':tech_id'          => $data['tech_id'],
            ':service_id'       => $data['service_id'],
            ':appointment_time' => $data['appointment_time'],
            ':status'           => $data['status'],
        ]);
        return (int)db()->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $stmt = db()->prepare(
            'UPDATE appointments
             SET client_name = :client_name, client_phone = :client_phone, tech_id = :tech_id,
                 service_id = :service_id, appointment_time = :appointment_time, status = :status
             WHERE appointment_id = :id'
        );
        $stmt->execute([
            ':client_name'      => $data['client_name'],
            ':client_phone'     => $data['client_phone'],
            ':tech_id'          => $data['tech_id'],
            ':service_id'       => $data['service_id'],
            ':appointment_time' => $data['appointment_time'],
            ':status'           => $data['status'],
            ':id'               => $id,
        ]);
    }

    public function updateStatus(int $id, string $status): void {
        $stmt = db()->prepare('UPDATE appointments SET status = :status WHERE appointment_id = :id');
        $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): int {
        $stmt = db()->prepare('DELETE FROM appointments WHERE appointment_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    // Can this appointment be cancelled by the current user?
    // Admin: any pending/confirmed one. Client: only pending/confirmed ones in the future.
    public static function canCancel(array $row, bool $isAdmin): bool {
        if (!in_array($row['status'], ['pending', 'confirmed'], true)) {
            return false;
        }
        return $isAdmin || strtotime($row['appointment_time']) > time();
    }
}
