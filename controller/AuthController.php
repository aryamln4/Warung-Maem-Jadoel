<?php
declare(strict_types=1);
class AuthController {
    public function __construct(private AuthModel $model) {
    }
    private function menuReturn(): int {
        return filter_var($_POST['menu_return'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
    }
    private function authPage(string $modal): string {
        $product=$this->menuReturn();
        return APP_URL.'/index.php?r='.($product ? 'public/menu&product='.$product : 'landing').'&'.$modal.'=1';
    }
    private function startAccountSession(array $account): void {
        $product=$this->menuReturn();
        // Session lama tidak boleh membawa role atau data checkout akun lain.
        $_SESSION = [];
        session_regenerate_id(true);
        if ($account['role'] === 'ADMIN') {
            $_SESSION['admin_id'] = $account['id'];
            $_SESSION['username'] = $account['username'];
            redirect(APP_URL.'/index.php?r=admin/dashboard');
        }
        $_SESSION['customer_id'] = $account['id'];
        redirect(APP_URL.'/index.php?r='.($product ? 'public/menu&product='.$product : 'order/menu'));
    }
    private function redirectSignedIn(): void {
        if (!empty($_SESSION['admin_id'])) {
            if ($this->model->findAdmin((int)$_SESSION['admin_id'])) redirect(APP_URL.'/index.php?r=admin/dashboard');
            unset($_SESSION['admin_id'], $_SESSION['username']);
        }
        if (!empty($_SESSION['customer_id'])) {
            $customer = $this->model->findCustomer((int)$_SESSION['customer_id']);
            if ($customer && $customer['status'] === 'AKTIF') redirect(APP_URL.'/index.php?r=order/menu');
            unset($_SESSION['customer_id'], $_SESSION['checkout'], $_SESSION['checkout_voucher']);
        }
    }
    public function register(): void {
        $this->redirectSignedIn();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect($this->authPage('register'));
        verify_csrf();
        $d = [];
        foreach (['username','nama','email','no_hp','password','password_confirmation'] as $field) {
            $d[$field] = is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
        }
        foreach (['username','nama','email','no_hp'] as $field) $d[$field] = trim($d[$field]);
        $errors = [];
        foreach (['username','nama','email','password','password_confirmation'] as $field) {
            if (trim($d[$field]) === '') $errors[] = 'Lengkapi semua kolom wajib.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
        if (strlen($d['password']) < 8) $errors[] = 'Sandi minimal 8 karakter.';
        if ($d['password'] !== $d['password_confirmation']) $errors[] = 'Konfirmasi sandi tidak sama.';
        if (!$errors && ($this->model->findCustomerByEmail($d['email']) || $this->model->findAdminByEmail($d['email']))) $errors[] = 'Email sudah digunakan.';
        if (!$errors) {
            try {
                $id = $this->model->createCustomer($d);
                $this->startAccountSession(['role'=>'CUSTOMER','id'=>$id]);
            } catch (Throwable $e) {
                error_log('[register] '.$e->getMessage());
                $errors[] = 'Registrasi gagal. Coba kembali atau gunakan email lain.';
            }
        }
        flash('register_error', implode(' ', array_unique($errors)));
        redirect($this->authPage('register'));
    }
    public function login(): void {
        $this->redirectSignedIn();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect($this->authPage('login'));
        verify_csrf();
        $fail = $_SESSION['_login_fail'] ?? ['n'=>0,'t'=>0];
        if (time() - (int)$fail['t'] >= 30) $fail = ['n'=>0,'t'=>0];
        if ((int)$fail['n'] >= 5) {
            flash('login_error', 'Terlalu banyak percobaan masuk. Tunggu 30 detik, lalu coba lagi.');
            redirect($this->authPage('login'));
        }
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        // Role ditentukan oleh akun terverifikasi di server, bukan input pengguna.
        $account = filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== ''
            ? $this->model->authenticate($email, $password) : null;
        if ($account !== null) $this->startAccountSession($account);
        $_SESSION['_login_fail'] = ['n'=>(int)$fail['n']+1,'t'=>time()];
        flash('login_error', 'Email atau kata sandi tidak sesuai. Periksa kembali data login Anda.');
        redirect($this->authPage('login'));
    }
    // URL lama tetap dapat digunakan, tetapi tidak memiliki formulir atau proses login terpisah.
    public function adminLogin(): void {
        $this->login();
    }
    public function profile(): void {
        if(empty($_SESSION['customer_id'])) redirect(APP_URL.'/index.php?r=auth/login');
        $id=(int)$_SESSION['customer_id'];
        $user=$this->model->findCustomer($id);
        $rewardPoints = (int)($user['poin_reward'] ?? 0);
        $rewardTicketCount = (new RewardModel())->ticketCount($id);
        if($_SERVER['REQUEST_METHOD']==='POST'){
            verify_csrf();
            $email=trim($_POST['email']??'');
            $nama=trim($_POST['nama']??'');
            $hp=trim($_POST['no_hp']??'');
            $errors=[];
            if($nama==='') $errors[]='Nama wajib diisi.';
            if(!filter_var($email,
            FILTER_VALIDATE_EMAIL)) $errors[]='Email tidak valid.';
            $other=$this->model->findCustomerByEmail($email);
            if(($other && (int)$other['id']!==$id) || ($email !== (string)$user['email'] && $this->model->findAdminByEmail($email))) $errors[]='Email sudah dipakai akun lain.';
            if(!$errors){
                $this->model->updateCustomer($id,
                ['nama'=>$nama,
                'email'=>$email,
                'no_hp'=>$hp,
                'password'=>trim($_POST['password']??'')]);
                flash('success',
                'Profil berhasil diperbarui.');
                redirect(APP_URL.'/index.php?r=auth/profile');
            }
        }
        require BASE_PATH.'/view/auth/profile.php';
    }
    public function logout(): void {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect(APP_URL.'/index.php?r=landing');
    }
    public function adminLogout(): void {
        $this->logout();
    }
    public function forgot(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(APP_URL.'/index.php?r=landing&forgot=1');
        verify_csrf();
        $email=is_string($_POST['email']??null) ? trim($_POST['email']) : '';
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
            flash('error','Masukkan alamat email yang valid.');
            redirect(APP_URL.'/index.php?r=landing&forgot=1');
        }
        // Cooldown sederhana per session, tanpa membocorkan apakah akun terdaftar.
        if (time()-(int)($_SESSION['_reset_request_at']??0)>=60) {
            $_SESSION['_reset_request_at']=time();
            $u=$this->model->findCustomerByEmail($email);
            if ($u && ($u['status']??'')==='AKTIF' && $this->model->canRequestPasswordReset((int)$u['id'])) {
                $raw=bin2hex(random_bytes(32));
                $hashedToken=hash('sha256',$raw);
                $this->model->createReset((int)$u['id'],$hashedToken);
                $link=APP_URL.'/index.php?r=auth/reset&token='.urlencode($raw);
                try {
                    // Alamat tujuan selalu diambil dari record pelanggan, bukan dari input pengiriman terpisah.
                    (new MailerService())->sendReset((string)$u['email'],(string)$u['nama'],$link);
                } catch (Throwable $e) {
                    $this->model->invalidateReset($hashedToken);
                    error_log('[Password Reset] Pengiriman email gagal: '.$e->getMessage());
                }
            }
        }
        redirect(APP_URL.'/index.php?r=auth/reset&requested=1');
    }
    public function reset(): void {
        header('Referrer-Policy: no-referrer');
        header('Cache-Control: no-store');
        $raw=$_SERVER['REQUEST_METHOD']==='POST' ? ($_POST['token']??'') : ($_GET['token']??'');
        if ($_SERVER['REQUEST_METHOD']!=='POST' && $raw==='' && ($_GET['requested']??'')==='1') {
            $awaitingEmail=true;
            require BASE_PATH.'/view/auth/reset.php';
            return;
        }
        $reset=is_string($raw) && preg_match('/^[a-f0-9]{64}$/D',$raw) ? $this->model->findValidReset(hash('sha256',$raw)) : null;
        if (!$reset) {
            flash('error','Tautan reset tidak valid atau sudah kedaluwarsa. Ajukan lupa sandi kembali.');
            redirect(APP_URL.'/index.php?r=auth/forgot');
        }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf();
            $password=$_POST['password']??'';
            if (!is_string($password) || strlen($password)<8 || strlen($password)>72) $error='Sandi harus 8–72 byte.';
            elseif ($password!==($_POST['password_confirmation']??'')) $error='Konfirmasi sandi tidak sama.';
            else {
                try { $this->model->resetPassword((int)$reset['id'],(int)$reset['pelanggan_id'],$password); }
                catch (RuntimeException $e) { flash('error','Tautan reset sudah digunakan atau tidak berlaku.'); redirect(APP_URL.'/index.php?r=auth/forgot'); }
                $_SESSION=[];
                session_regenerate_id(true);
                flash('success','Sandi berhasil diubah. Silakan masuk.');
                redirect(APP_URL.'/index.php?r=auth/login');
            }
        }
        require BASE_PATH.'/view/auth/reset.php';
    }
}
