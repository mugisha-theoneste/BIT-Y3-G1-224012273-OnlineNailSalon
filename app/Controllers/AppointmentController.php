<?php
// app/Controllers/AppointmentController.php
// Clients: book, view and cancel their own appointments.
// Admins: everything, including edit, status change and delete.

class AppointmentController {
    private Appointment $appointments;
    private Service $services;
    private Technician $technicians;

    public function __construct() {
        $this->appointments = new Appointment();
        $this->services     = new Service();
        $this->technicians  = new Technician();
    }

    // ----- List with filters -----
    public function index(): void {
        require_login();
        $admin = is_admin();

        $status = $_GET['status'] ?? '';
        $date   = $_GET['date'] ?? '';
        $filters = [
            'status' => in_array($status, Appointment::STATUSES, true) ? $status : '',
            'date'   => (AppointmentValidator::parseTime($date . ' 00:00') !== null) ? $date : '',
            'q'      => $admin ? trim($_GET['q'] ?? '') : '',
        ];

        $rows = $this->appointments->search($filters, $admin ? null : current_user()['user_id']);
        render('appointments/index', [
            'appointments' => $rows,
            'filters'      => $filters,
            'isAdmin'      => $admin,
        ], $admin ? 'Appointments' : 'My appointments');
    }

    // ----- Booking / edit form -----
    public function form(): void {
        require_login();
        $id = request_id($_GET, 'id');

        if ($id !== null) {                       // editing is for admins only
            require_admin();
            $row = $this->appointments->find($id) ?? not_found('Appointment not found.');
            $old = $row;
            $old['appointment_time'] = date('Y-m-d\TH:i', strtotime($row['appointment_time']));
        } else {
            $me  = (new User())->findById(current_user()['user_id']);
            $old = ['client_phone' => $me['phone'] ?? '', 'status' => 'pending'];
            // Coming from the price list: ?service_id=3 preselects that service
            $wanted = request_id($_GET, 'service_id');
            if ($wanted !== null && $this->services->find($wanted)) {
                $old['service_id'] = $wanted;
            }
        }
        $this->renderForm($id, $old, []);
    }

    public function store(): void {
        require_login();
        $admin  = is_admin();
        $input  = $_POST;
        $errors = AppointmentValidator::validate($input, $this->services, $this->technicians,
                                                 $this->appointments, true, $admin);
        if ($errors) {
            $this->renderForm(null, $input, $errors);
            return;
        }
        $id = $this->appointments->create(current_user()['user_id'], AppointmentValidator::clean($input, $admin));
        flash_set('success', 'Appointment booked successfully.');
        redirect('appointment-view', ['id' => $id]);
    }

    public function update(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null || !$this->appointments->find($id)) {
            not_found('Appointment not found.');
        }
        $input  = $_POST;
        $errors = AppointmentValidator::validate($input, $this->services, $this->technicians,
                                                 $this->appointments, false, true, $id);
        if ($errors) {
            $this->renderForm($id, $input, $errors);
            return;
        }
        $this->appointments->update($id, AppointmentValidator::clean($input, true));
        flash_set('success', 'Appointment updated.');
        redirect('appointment-view', ['id' => $id]);
    }

    // ----- Details -----
    public function show(): void {
        require_login();
        $appointment = $this->findAllowed();
        render('appointments/show', [
            'a'         => $appointment,
            'isAdmin'   => is_admin(),
            'canCancel' => Appointment::canCancel($appointment, is_admin()),
        ], 'Appointment #' . $appointment['appointment_id']);
    }

    // ----- Status change (admin) -----
    public function status(): void {
        require_admin();
        $id     = request_id($_POST, 'id');
        $status = $_POST['status'] ?? '';
        $a      = $id !== null ? $this->appointments->find($id) : null;
        if (!$a) {
            not_found('Appointment not found.');
        }

        $back = ($_POST['return'] ?? '') === 'view' ? ['appointment-view', ['id' => $id]] : ['appointments', []];

        if (!in_array($status, Appointment::STATUSES, true)) {
            flash_set('error', 'Invalid status.');
        } elseif ($status !== 'cancelled' && $a['status'] === 'cancelled'
                  && $this->appointments->hasOverlap(
                        (int)$a['tech_id'], $a['appointment_time'],
                        date('Y-m-d H:i:s', strtotime($a['appointment_time']) + (int)$a['duration_minutes'] * 60), $id)) {
            // Re-activating a cancelled appointment must not create a double booking
            flash_set('error', 'Cannot reactivate: the technician has another appointment at that time.');
        } else {
            $this->appointments->updateStatus($id, $status);
            flash_set('success', 'Status changed to ' . $status . '.');
        }
        redirect($back[0], $back[1]);
    }

    // ----- Cancel (owner or admin) -----
    public function cancel(): void {
        require_login();
        $a = $this->findAllowed(true);
        if (!Appointment::canCancel($a, is_admin())) {
            flash_set('error', 'This appointment can no longer be cancelled.');
        } else {
            $this->appointments->updateStatus((int)$a['appointment_id'], 'cancelled');
            flash_set('success', 'Appointment cancelled.');
        }
        redirect('appointments');
    }

    // ----- Delete (admin) -----
    public function delete(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null) {
            not_found('Appointment not found.');
        }
        $deleted = $this->appointments->delete($id);
        flash_set($deleted ? 'success' : 'error', $deleted ? 'Appointment deleted.' : 'Appointment not found.');
        redirect('appointments');
    }

    // ----- Helpers -----

    // Load the appointment from ?id= (or POST id). A client may only reach their own;
    // someone else's appointment looks like "not found".
    private function findAllowed(bool $fromPost = false): array {
        $id = request_id($fromPost ? $_POST : $_GET, 'id');
        $a  = $id !== null ? $this->appointments->find($id) : null;
        if (!$a || (!is_admin() && (int)$a['user_id'] !== current_user()['user_id'])) {
            not_found('Appointment not found.');
        }
        return $a;
    }

    private function renderForm(?int $id, array $old, array $errors): void {
        render('appointments/form', [
            'id'          => $id,
            'old'         => $old,
            'errors'      => $errors,
            'services'    => $this->services->all(),
            'technicians' => $this->technicians->all(),
            'isAdmin'     => is_admin(),
            'scripts'     => ['js/availability.js'],
        ], $id ? 'Edit appointment' : 'Book an appointment');
    }
}
