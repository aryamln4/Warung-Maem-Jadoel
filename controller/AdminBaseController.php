<?php
declare(strict_types=1);
abstract class AdminBaseController {
    protected function guard(): void {
        if(empty($_SESSION['admin_id']))redirect(APP_URL.'/index.php?r=auth/admin-login');
        $q=Database::connection()->prepare("SELECT 1 FROM users WHERE id=? AND role='ADMIN'");
        $q->execute([(int)$_SESSION['admin_id']]);
        if (!$q->fetchColumn()) { unset($_SESSION['admin_id']); redirect(APP_URL.'/index.php?r=auth/admin-login'); }
    }
    protected function ensureInventoryTables(): void {
        // Skema dikelola melalui database.sql dan migrasi, bukan DDL saat request.
        Database::connection()->query('SELECT id FROM bahan_baku LIMIT 0');
    }
}
