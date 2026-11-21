<?php
// app/Controllers/ApiController.php -- read-only JSON endpoints (Day 9)
// Success shape: {"data": ..., "meta": {...}}    Error shape: {"message": "..."} with a status code.

class ApiController {
    // GET index.php?route=api-services&q=gel   (public: the price list is not secret)
    public function services(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        if (text_length($q) > 100) {
            json_response(['message' => 'Search text is too long (maximum 100 characters).'], 400);
        }

        $data = [];
        foreach ((new Service())->search($q) as $row) {
            $data[] = [
                'service_id'       => (int)$row['service_id'],
                'name'             => $row['name'],
                'price'            => (float)$row['price'],
                'duration_minutes' => (int)$row['duration_minutes'],
            ];
        }
        json_response(['data' => $data, 'meta' => ['count' => count($data), 'query' => $q]]);
    }

    // GET index.php?route=api-availability&tech_id=1&service_id=2&date=2026-12-01   (login required)
    public function availability(): void {
        if (!is_logged_in()) {
            json_response(['message' => 'Please log in to check availability.'], 401);
        }

        $techId    = request_id($_GET, 'tech_id');
        $serviceId = request_id($_GET, 'service_id');
        if ($techId === null || $serviceId === null) {
            json_response(['message' => 'tech_id and service_id are required.'], 400);
        }

        $day = AppointmentValidator::parseTime(trim((string)($_GET['date'] ?? '')) . ' 00:00');
        if ($day === null) {
            json_response(['message' => 'date must be a valid date in the format YYYY-MM-DD.'], 400);
        }
        if ($day < new DateTime('today')) {
            json_response(['message' => 'Choose today or a future date.'], 400);
        }
        if ($day > new DateTime('+' . MAX_BOOKING_DAYS . ' days')) {
            json_response(['message' => 'Appointments can only be booked up to ' . MAX_BOOKING_DAYS . ' days ahead.'], 400);
        }

        $service = (new Service())->find($serviceId);
        if (!$service || !(new Technician())->find($techId)) {
            json_response(['message' => 'Technician or service not found.'], 404);
        }

        // Only an admin editing an appointment may ignore that appointment's own time
        $exclude = is_admin() ? request_id($_GET, 'exclude') : null;

        $slots = (new Appointment())->freeSlots($techId, $day, (int)$service['duration_minutes'], $exclude);
        json_response(['data' => $slots, 'meta' => [
            'count'            => count($slots),
            'date'             => $day->format('Y-m-d'),
            'tech_id'          => $techId,
            'service_id'       => $serviceId,
            'duration_minutes' => (int)$service['duration_minutes'],
        ]]);
    }
}
