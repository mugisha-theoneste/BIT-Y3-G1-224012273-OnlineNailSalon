<?php
// app/Controllers/ServiceController.php -- admin only: list, form, store, update, delete

class ServiceController {
    private Service $services;

    public function __construct() {
        $this->services = new Service();
    }

    public function index(): void {
        require_admin();
        render('services/index', ['services' => $this->services->all()], 'Services');
    }

    public function form(): void {
        require_admin();
        $id  = request_id($_GET, 'id');
        $old = [];
        if ($id !== null) {
            $old = $this->services->find($id) ?? not_found('Service not found.');
        }
        render('services/form', ['id' => $id, 'old' => $old, 'errors' => []],
               $id ? 'Edit service' : 'Add service');
    }

    public function store(): void {
        require_admin();
        $input  = $_POST;
        $errors = ServiceValidator::validate($input, $this->services);
        if ($errors) {
            render('services/form', ['id' => null, 'old' => $input, 'errors' => $errors], 'Add service');
            return;
        }
        $this->services->create(ServiceValidator::clean($input));
        flash_set('success', 'Service added.');
        redirect('services');
    }

    public function update(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null || !$this->services->find($id)) {
            not_found('Service not found.');
        }
        $input  = $_POST;
        $errors = ServiceValidator::validate($input, $this->services, $id);
        if ($errors) {
            render('services/form', ['id' => $id, 'old' => $input, 'errors' => $errors], 'Edit service');
            return;
        }
        $this->services->update($id, ServiceValidator::clean($input));
        flash_set('success', 'Service updated.');
        redirect('services');
    }

    public function delete(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null) {
            not_found('Service not found.');
        }
        try {
            $deleted = $this->services->delete($id);
            flash_set($deleted ? 'success' : 'error', $deleted ? 'Service deleted.' : 'Service not found.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash_set('error', 'This service cannot be deleted because appointments are linked to it.');
        }
        redirect('services');
    }
}
