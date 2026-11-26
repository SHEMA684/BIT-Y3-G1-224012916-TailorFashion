<?php
declare(strict_types=1);

class DashboardController {
    public function index(): void {
        $pdo = db();
        $counts = [];
        foreach (['orders', 'customers', 'tailors', 'users'] as $t) {
            $counts[$t] = (int)$pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
        }
        $byStatus = $pdo->query('SELECT status, COUNT(*) n FROM orders GROUP BY status')->fetchAll();
        $revenue = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM orders WHERE status <> 'cancelled'")->fetchColumn();
        view('dashboard/index', compact('counts', 'byStatus', 'revenue') + ['title' => 'Dashboard']);
    }
}
