<?php
// app/Controllers/DashboardController.php

class DashboardController {
    public function index(): void {
        require_login();

        $appointments = new Appointment();
        $admin   = is_admin();
        $ownerId = $admin ? null : current_user()['user_id'];   // clients see only their own data

        $counts = $appointments->countByStatus($ownerId);
        $recent = $appointments->recent(5, $ownerId);

        $data = [
            'isAdmin'         => $admin,
            'counts'          => $counts,
            'totalAppointments' => array_sum($counts),
            'recent'          => $recent,
            'totalTechnicians' => $admin ? (new Technician())->count() : 0,
            'totalServices'    => $admin ? (new Service())->count() : 0,
            'totalClients'     => $admin ? (new User())->countByRole('client') : 0,
        ];
        render('dashboard/index', $data, 'Dashboard');
    }
}
