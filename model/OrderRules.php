<?php
declare(strict_types=1);

/** Aturan perpindahan status sesuai cara pelanggan menerima pesanan. */
final class OrderRules {
    /**
     * Menentukan kolom papan pesanan admin.
     * Kolom keempat adalah antrean siap/menunggu konfirmasi akhir, bukan arsip final.
     */
    public static function boardStage(string $status): string {
        return match ($status) {
            'MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI' => 'masuk',
            'DITERIMA' => 'diterima',
            'DIPROSES' => 'proses',
            'SIAP_DIANTAR', 'DIKIRIM', 'SIAP_DIAMBIL',
            'SIAP_DISAJIKAN', 'DISAJIKAN', 'DIKEMAS', 'SEDANG_DIANTAR' => 'selesai',
            default => 'arsip',
        };
    }

    public static function canMove(string $type, string $from, string $to): bool {
        // Penyelesaian akhir hanya boleh dilakukan dari tahap siap/penyerahan.
        if ($to === 'SELESAI') {
            return match ($type) {
                'DELIVERY' => in_array($from, ['DIKIRIM', 'SEDANG_DIANTAR'], true),
                'TAKEAWAY' => in_array($from, ['SIAP_DIAMBIL', 'DIKEMAS', 'SEDANG_DIANTAR'], true),
                'DINE_IN' => in_array($from, ['SIAP_DISAJIKAN', 'DISAJIKAN', 'DIKEMAS', 'SEDANG_DIANTAR'], true),
                default => false,
            };
        }

        // Dukungan data lama yang masih memakai status DIKEMAS untuk Delivery.
        if ($type === 'DELIVERY' && $from === 'DIKEMAS' && $to === 'DIKIRIM') {
            return true;
        }

        $chain = match ($type) {
            'DELIVERY' => ['DITERIMA', 'DIPROSES', 'SIAP_DIANTAR', 'DIKIRIM'],
            'TAKEAWAY' => ['DITERIMA', 'DIPROSES', 'SIAP_DIAMBIL'],
            'DINE_IN' => ['DITERIMA', 'DIPROSES', 'SIAP_DISAJIKAN'],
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
