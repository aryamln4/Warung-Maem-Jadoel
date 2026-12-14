<?php
declare(strict_types=1);

/** Aturan perpindahan status sesuai cara pelanggan menerima pesanan. */
final class OrderRules {
    public static function canMove(string $type, string $from, string $to): bool {
        // Alur baru Dine-in dibuat ringkas: setelah siap disajikan, pesanan langsung selesai.
        // Status SIAP_DISAJIKAN/DISAJIKAN tetap didukung hanya untuk transaksi lama.
        if ($type === 'DINE_IN' && in_array($from, ['SIAP_DISAJIKAN', 'DISAJIKAN'], true) && $to === 'SELESAI') {
            return true;
        }
        $chain = match ($type) {
            'DELIVERY' => ['DITERIMA', 'DIPROSES', 'SIAP_DIANTAR', 'DIKIRIM', 'SELESAI'],
            'TAKEAWAY' => ['DITERIMA', 'DIPROSES', 'SIAP_DIAMBIL', 'SELESAI'],
            'DINE_IN' => ['DITERIMA', 'DIPROSES', 'SELESAI'],
            default => [],
        };
        $index = array_search($from, $chain, true);
        return $index !== false && ($chain[$index + 1] ?? null) === $to;
    }

    public static function canCancel(array $order): bool {
        $status = (string)($order['status_pesanan'] ?? '');
        $method = (string)($order['metode_bayar'] ?? '');
        $payment = (string)($order['status_pembayaran'] ?? '');
        if (!in_array($status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI', 'DITERIMA', 'DIPROSES'], true)) return false;
        if ($method === 'TUNAI' && $payment === 'TERVERIFIKASI') return false;
        if ($payment === 'TERVERIFIKASI' && !($method === 'QRIS' && in_array($status, ['DITERIMA', 'DIPROSES'], true))) return false;
        return true;
    }
}
