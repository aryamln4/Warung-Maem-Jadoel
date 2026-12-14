<?php
declare(strict_types=1);
require_once __DIR__.'/../model/BaseModel.php';
require_once __DIR__.'/../model/CrmModel.php';

$cases = [
    [0, 'BARU'], [1, 'REGULER'], [5, 'REGULER'], [6, 'LOYAL'], [20, 'LOYAL'],
];
foreach ($cases as [$orders, $expected]) {
    if (CrmModel::segmentForOrders($orders) !== $expected) {
        throw new RuntimeException("Segmentasi pesanan {$orders} tidak sesuai.");
    }
}
$activityCases = [
    [null, 'BELUM'], [-1, 'BELUM'], [0, 'AKTIF'], [30, 'AKTIF'],
    [31, 'PERLU_PERHATIAN'], [90, 'PERLU_PERHATIAN'], [91, 'TIDAK_AKTIF'], [365, 'TIDAK_AKTIF'],
];
foreach ($activityCases as [$days, $expected]) {
    if (CrmModel::activityForDays($days) !== $expected) {
        throw new RuntimeException('Klasifikasi aktivitas pelanggan tidak sesuai.');
    }
}
echo "CRM rules: PASS (13 cases)\n";
