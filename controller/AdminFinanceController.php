<?php
declare(strict_types=1);
class AdminFinanceController extends AdminBaseController {
    public function finance(): void {
        $this->guard();
        $this->ensureInventoryTables();
        [$from, $to] = $this->selectedPeriod();
        $f = new FinanceModel();
        $summary = $f->summary($from, $to);
        $sales = $f->salesSummary($from, $to);
        $top = $f->topProducts($from, $to);
        $ledgerEntries = $f->ledgerEntries($from, $to);
        $expenseBreakdown = $f->expenseBreakdown($from, $to);
        $ledgerPerPage = 10;
        $ledgerTotal = count($ledgerEntries);
        $ledgerPages = max(1, (int)ceil($ledgerTotal / $ledgerPerPage));
        $ledgerPage = filter_var($_GET['ledger_page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $ledgerPage = min($ledgerPage, $ledgerPages);
        $ledgerRows = array_slice($ledgerEntries, ($ledgerPage - 1) * $ledgerPerPage, $ledgerPerPage);
        $exportUrl = APP_URL . '/index.php?' . http_build_query(['r' => 'admin/export', 'from' => $from, 'to' => $to]);
        require BASE_PATH.'/view/admin/finance.php';
    }

    private function selectedPeriod(): array {
        $today = date('Y-m-d');
        $from = $this->validDate($_GET['from'] ?? null, date('Y-m-01'));
        $to = $this->validDate($_GET['to'] ?? null, $today);
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        return [$from, $to];
    }

    private function validDate(mixed $value, string $fallback): string {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return $fallback;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('Y-m-d') !== $value) return $fallback;
        return $value;
    }
    public function addFinance(): void {
        $this->guard();
        verify_csrf();
        try {
            $jenis = strtoupper(trim((string)($_POST['jenis'] ?? '')));
            if (!in_array($jenis, ['PEMASUKAN', 'PENGELUARAN'], true)) {
                throw new RuntimeException('Jenis pencatatan harus pemasukan atau pengeluaran.');
            }
            $tanggal = AdminFormRules::date($_POST['tanggal'] ?? null);
            if (!$tanggal) throw new RuntimeException('Tanggal wajib diisi.');
            $data = [
                'tanggal' => $tanggal,
                'jenis' => $jenis,
                'kategori' => AdminFormRules::text($_POST['kategori'] ?? '', 100, true),
                'jumlah' => AdminFormRules::decimal($_POST['jumlah'] ?? '', 10, 2, true),
                'keterangan' => AdminFormRules::text($_POST['keterangan'] ?? '', 255),
            ];
            (new FinanceModel())->add($data);
            flash('success', 'Pencatatan kas berhasil disimpan dan masuk ke laporan keuangan.');
        } catch (Throwable $e) {
            if ($e instanceof PDOException) error_log('[Finance manual] ' . $e->getMessage());
            flash('error', $e instanceof PDOException ? 'Pencatatan kas gagal disimpan. Periksa database.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/finance');
    }
    public function saveExpense(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        $id=(int)($_POST['id']??0);
        $d=[
        'tanggal'=>$_POST['tanggal']??date('Y-m-d'),
        'kategori'=>trim((string)($_POST['kategori']??'')),
        'jumlah'=>(float)($_POST['jumlah']??0),
        'keterangan'=>trim((string)($_POST['keterangan']??'')),
        'bukti'=>trim((string)($_POST['bukti']??'')),
        'created_by'=>$_SESSION['username']??'admin',
        ];
        if($d['kategori']===''||$d['jumlah']<=0){
            flash('error',
            'Kategori dan nominal pengeluaran wajib diisi.');
            redirect(APP_URL.'/index.php?r=admin/operations&tab=pengeluaran');
        }
        try {
            $d['tanggal']=AdminFormRules::date($d['tanggal']);
            if(!$d['tanggal']) throw new RuntimeException('Tanggal wajib diisi.');
            $d['jumlah']=AdminFormRules::decimal($_POST['jumlah']??'',10,2,true);
            $d['kategori']=AdminFormRules::text($d['kategori'],100,true);
            $d['keterangan']=AdminFormRules::text($d['keterangan'],255);
            $d['bukti']=AdminFormRules::text($d['bukti'],255);
            $f=new FinanceModel();
            if($id && !$f->isPurchaseExpense($id) && !$f->findExpense($id)) throw new RuntimeException('Pengeluaran tidak ditemukan atau tidak boleh diedit.');
            if($id && $f->isPurchaseExpense($id)){
                flash('error',
                'Pengeluaran pembelian bahan tidak dapat diubah dari sini. Batalkan pembelian pada Produk & Stok.');
                redirect(APP_URL.'/index.php?r=admin/operations&tab=pengeluaran');
            }
            if($id){
                $f->updateExpense($id,
                $d);
                flash('success',
                'Pengeluaran diperbarui. Laporan laba/rugi ikut menyesuaikan.');
            }  else {
                $f->addExpense($d);
                flash('success',
                'Pengeluaran dicatat. Laporan laba/rugi ikut menyesuaikan.');
            }
        }  catch(Throwable $e) {
            flash('error',
            'Pengeluaran gagal disimpan.');
        }
        redirect(APP_URL.'/index.php?r=admin/operations&tab=pengeluaran');
    }
    public function deleteExpense(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        $id=(int)($_POST['id']??0);
        $f=new FinanceModel();
        if($id>0 && $f->isPurchaseExpense($id)){
            flash('error',
            'Pengeluaran ini berasal dari pembelian bahan baku. Batalkan lewat tab Produk & Stok → Stok Bahan Baku agar stok ikut kembali.');
            redirect(APP_URL.'/index.php?r=admin/operations&tab=pengeluaran');
        }
        if($id>0) $f->deleteExpense($id);
        flash('success',
        'Pengeluaran dihapus dari laporan.');
        redirect(APP_URL.'/index.php?r=admin/operations&tab=pengeluaran');
    }
    public function export(): void {
        $this->guard();
        $this->ensureInventoryTables();
        [$from, $to] = $this->selectedPeriod();
        $f = new FinanceModel();
        $summary = $f->summary($from, $to);
        $ledger = $f->ledgerEntries($from, $to);
        $breakdown = $f->expenseBreakdown($from, $to);
        $sales = $f->transactionSales($from, $to);
        $daily = $f->salesSummary($from, $to);
        $top = $f->topProducts($from, $to);
        $purchases = $f->materialPurchases($from, $to);

        $money = static fn($amount): array => ['value' => (float)$amount, 'format' => 'currency'];
        $summaryRows = [
            ['Komponen', 'Nilai'],
            ['Periode laporan', $from . ' s.d. ' . $to],
            ['Penjualan terverifikasi', $money($summary['PENJUALAN'] ?? 0)],
            ['Pemasukan manual', $money($summary['PEMASUKAN'] ?? 0)],
            ['Total pemasukan', $money($summary['PEMASUKAN_TOTAL'] ?? 0)],
            ['Pengeluaran', $money(($summary['PENGELUARAN'] ?? 0) - ($summary['REFUND'] ?? 0))],
            ['Refund selesai', $money($summary['REFUND'] ?? 0)],
            ['Total pengeluaran termasuk refund', $money($summary['PENGELUARAN'] ?? 0)],
            ['Pendapatan bersih / laba-rugi kas', $money($summary['LABA_RUGI'] ?? 0)],
            [],
            ['Rincian pengeluaran berdasarkan kategori', 'Jumlah'],
        ];
        foreach ($breakdown as $item) $summaryRows[] = [(string)$item['kategori'], $money($item['total'])];

        $cashRows = [['Tanggal', 'Referensi', 'Arus Kas', 'Sumber', 'Kategori', 'Keterangan', 'Pemasukan (Rp)', 'Pengeluaran (Rp)']];
        $expenseRows = [['Tanggal', 'Referensi', 'Sumber', 'Kategori', 'Keterangan', 'Jumlah Pengeluaran (Rp)']];
        foreach ($ledger as $entry) {
            $isIncome = ($entry['jenis'] ?? '') === 'PEMASUKAN';
            $income = $isIncome ? $money($entry['jumlah']) : '';
            $expense = !$isIncome ? $money($entry['jumlah']) : '';
            $cashRows[] = [
                (string)$entry['tanggal'], (string)$entry['referensi'], (string)$entry['jenis'],
                (string)$entry['sumber'], (string)$entry['kategori'], (string)$entry['keterangan'],
                $income, $expense,
            ];
            if (!$isIncome) {
                $expenseRows[] = [
                    (string)$entry['tanggal'], (string)$entry['referensi'], (string)$entry['sumber'],
                    (string)$entry['kategori'], (string)$entry['keterangan'], $money($entry['jumlah']),
                ];
            }
        }

        $salesRows = [['No. Pesanan', 'Tanggal', 'Pelanggan', 'Jenis Pesanan', 'Metode Bayar', 'Status Pembayaran', 'Status Pesanan', 'Ongkir (Rp)', 'Total (Rp)']];
        foreach ($sales as $row) $salesRows[] = [
            (string)$row['nomor_pesanan'], (string)$row['tanggal'], (string)$row['pelanggan'],
            (string)$row['jenis_pesanan'], (string)$row['metode_bayar'], (string)$row['status_pembayaran'],
            (string)$row['status_pesanan'], $money($row['ongkir'] ?? 0), $money($row['total_bayar'] ?? 0),
        ];

        $dailyRows = [['Tanggal', 'Jumlah Transaksi', 'Total Penjualan (Rp)']];
        foreach ($daily as $row) $dailyRows[] = [(string)$row['tanggal'], (int)$row['transaksi'], $money($row['total'])];

        $topRows = [['Produk', 'Jumlah Terjual', 'Omzet (Rp)']];
        foreach ($top as $row) $topRows[] = [(string)$row['nama_produk'], (int)$row['qty'], $money($row['omzet'])];

        $purchaseRows = [['Tanggal', 'ID Pembelian', 'Bahan Baku', 'Jumlah', 'Satuan', 'Harga Satuan (Rp)', 'Total (Rp)', 'Keterangan', 'Dicatat Oleh']];
        foreach ($purchases as $row) $purchaseRows[] = [
            (string)$row['tanggal'], 'PB-' . (int)$row['id'], (string)$row['nama_bahan'],
            ['value' => (float)$row['jumlah'], 'format' => 'decimal'], (string)$row['satuan'],
            $money($row['harga_satuan']), $money($row['total']), (string)($row['keterangan'] ?? ''), (string)($row['created_by'] ?? ''),
        ];

        require_once BASE_PATH . '/services/SimpleXlsxWriter.php';
        SimpleXlsxWriter::download('laporan-keuangan-' . $from . '-sampai-' . $to . '.xlsx', [
            ['name' => 'Ringkasan', 'rows' => $summaryRows],
            ['name' => 'Buku Kas', 'rows' => $cashRows],
            ['name' => 'Penjualan', 'rows' => $salesRows],
            ['name' => 'Pengeluaran', 'rows' => $expenseRows],
            ['name' => 'Penjualan Harian', 'rows' => $dailyRows],
            ['name' => 'Produk Terlaris', 'rows' => $topRows],
            ['name' => 'Pembelian Bahan', 'rows' => $purchaseRows],
        ]);
    }

}
