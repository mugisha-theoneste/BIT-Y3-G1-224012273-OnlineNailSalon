<?php
// app/Services/AppointmentValidator.php -- booking rules shared by booking, admin create and admin edit

class AppointmentValidator {
    // Accepts "2026-11-25T10:00" (browser) or "2026-11-25 10:00". Returns null if invalid.
    public static function parseTime(string $value): ?DateTime {
        foreach (['Y-m-d\TH:i', 'Y-m-d H:i'] as $format) {
            $dt = DateTime::createFromFormat($format, $value);
            if ($dt && $dt->format($format) === $value) {   // rejects dates like 2026-02-30
                return $dt;
            }
        }
        return null;
    }

    public static function validate(array $input, Service $services, Technician $technicians,
                                    Appointment $appointments, bool $isNew, bool $isAdmin,
                                    ?int $excludeId = null): array {
        $errors = [];

        $name = trim($input['client_name'] ?? '');
        if ($name === '') {
            $errors['client_name'] = 'Client name is required.';
        } elseif (text_length($name) < 2 || text_length($name) > 100) {
            $errors['client_name'] = 'Name must be between 2 and 100 characters.';
        }

        $phone = clean_phone($input['client_phone'] ?? '');
        if ($phone === '') {
            $errors['client_phone'] = 'Phone number is required.';
        } elseif (!is_valid_phone($phone)) {
            $errors['client_phone'] = 'Enter a valid phone number (9 to 15 digits).';
        }

        $service = null;
        $serviceId = request_id($input, 'service_id');
        if ($serviceId === null || !($service = $services->find($serviceId))) {
            $errors['service_id'] = 'Please choose a service.';
        }

        $techId = request_id($input, 'tech_id');
        if ($techId === null || !$technicians->find($techId)) {
            $errors['tech_id'] = 'Please choose a technician.';
        }

        // Clients can never choose a status: their bookings are always "pending"
        $status = $isAdmin ? (string)($input['status'] ?? '') : 'pending';
        if (!in_array($status, Appointment::STATUSES, true)) {
            $errors['status'] = 'Choose a valid status.';
        }

        // ----- Date and time -----
        $timeText = trim($input['appointment_time'] ?? '');
        $start = null;
        if ($timeText === '') {
            $errors['appointment_time'] = 'Choose a date and time.';
        } elseif (!($start = self::parseTime($timeText))) {
            $errors['appointment_time'] = 'Enter a valid date and time.';
        } elseif ((int)$start->format('i') % SLOT_MINUTES !== 0) {
            $errors['appointment_time'] = 'Start time must be on a ' . SLOT_MINUTES . '-minute step (for example 10:00, 10:15, 10:30).';
        } elseif ($isNew && $start <= new DateTime('now')) {
            $errors['appointment_time'] = 'Appointments cannot be booked in the past.';
        } elseif ($isNew && $start > new DateTime('+' . MAX_BOOKING_DAYS . ' days')) {
            $errors['appointment_time'] = 'Appointments can only be booked up to ' . MAX_BOOKING_DAYS . ' days ahead.';
        }

        // ----- Opening hours and overlap (need a valid time and a valid service) -----
        if (!isset($errors['appointment_time']) && $start && $service) {
            $end   = (clone $start)->modify('+' . (int)$service['duration_minutes'] . ' minutes');
            $open  = (clone $start)->setTime(SALON_OPEN_HOUR, 0);
            $close = (clone $start)->setTime(SALON_CLOSE_HOUR, 0);

            if ($start < $open || $end > $close) {
                $errors['appointment_time'] = sprintf(
                    'The salon is open from %02d:00 to %02d:00. This service would run from %s to %s.',
                    SALON_OPEN_HOUR, SALON_CLOSE_HOUR, $start->format('H:i'), $end->format('H:i')
                );
            } elseif (!isset($errors['tech_id'])
                      && $status !== 'cancelled'
                      && $appointments->hasOverlap($techId, $start->format('Y-m-d H:i:00'),
                                                    $end->format('Y-m-d H:i:00'), $excludeId)) {
                $errors['appointment_time'] = 'This technician is already booked at that time. Please choose another time or technician.';
            }
        }

        return $errors;
    }

    // Clean values ready for the database
    public static function clean(array $input, bool $isAdmin): array {
        $start = self::parseTime(trim($input['appointment_time']));
        return [
            'client_name'      => trim($input['client_name']),
            'client_phone'     => clean_phone($input['client_phone']),
            'service_id'       => (int)$input['service_id'],
            'tech_id'          => (int)$input['tech_id'],
            'appointment_time' => $start->format('Y-m-d H:i:00'),
            'status'           => $isAdmin ? $input['status'] : 'pending',   // clients can never choose a status
        ];
    }
}
