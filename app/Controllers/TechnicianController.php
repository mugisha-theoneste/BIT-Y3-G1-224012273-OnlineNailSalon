<?php
// app/Controllers/TechnicianController.php -- admin only: list, form, store, update, delete

class TechnicianController {
    private Technician $technicians;

    public function __construct() {
        $this->technicians = new Technician();
    }

    public function index(): void {
        require_admin();
        $search = trim($_GET['q'] ?? '');
        render('technicians/index', [
            'technicians' => $this->technicians->all($search),
            'search'      => $search,
        ], 'Technicians');
    }

    // Shows the same form for "add" (no id) and "edit" (?id=...)
    public function form(): void {
        require_admin();
        $id  = request_id($_GET, 'id');
        $old = [];
        if ($id !== null) {
            $old = $this->technicians->find($id) ?? not_found('Technician not found.');
        }
        render('technicians/form', ['id' => $id, 'old' => $old, 'errors' => []],
               $id ? 'Edit technician' : 'Add technician');
    }

    public function store(): void {
        require_admin();
        $input  = $_POST;
        $errors = TechnicianValidator::validate($input);
        if ($errors) {
            render('technicians/form', ['id' => null, 'old' => $input, 'errors' => $errors], 'Add technician');
            return;
        }
        $this->technicians->create(TechnicianValidator::clean($input));
        flash_set('success', 'Technician added.');
        redirect('technicians');
    }

    public function update(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null || !$this->technicians->find($id)) {
            not_found('Technician not found.');
        }
        $input  = $_POST;
        $errors = TechnicianValidator::validate($input);
        if ($errors) {
            render('technicians/form', ['id' => $id, 'old' => $input, 'errors' => $errors], 'Edit technician');
            return;
        }
        $this->technicians->update($id, TechnicianValidator::clean($input));
        flash_set('success', 'Technician updated.');
        redirect('technicians');
    }

    public function delete(): void {
        require_admin();
        $id = request_id($_POST, 'id');
        if ($id === null) {
            not_found('Technician not found.');
        }
        try {
            $deleted = $this->technicians->delete($id);
            flash_set($deleted ? 'success' : 'error', $deleted ? 'Technician deleted.' : 'Technician not found.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash_set('error', 'This technician cannot be deleted because appointments are linked to them.');
        }
        redirect('technicians');
    }
}
