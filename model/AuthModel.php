<?php
declare(strict_types=1);
class AuthModel extends BaseModel {
    public function findAdminByEmail(string $email): ?array {
        $s = $this->db->prepare("SELECT id, username, email, password, role FROM users WHERE email=? AND role='ADMIN' LIMIT 1");
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }
    public function findAdmin(int $id): ?array {
        $s = $this->db->prepare("SELECT id, username, email, role FROM users WHERE id=? AND role='ADMIN' LIMIT 1");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    public function authenticate(string $email, string $password): ?array {
        $admin = $this->findAdminByEmail($email);
        $customer = $this->findCustomerByEmail($email);
        $adminMatch = $admin && ($admin['role'] ?? '') === 'ADMIN' && password_verify($password, $admin['password']);
        $customerMatch = $customer && ($customer['status'] ?? '') === 'AKTIF' && password_verify($password, $customer['password']);
        // Bila kedua akun cocok, jangan menentukan hak akses secara arbitrer.
        if ($adminMatch && $customerMatch) {
            error_log('[auth] Ambiguous login: administrator and customer credentials both match.');
            return null;
        }
        if ($adminMatch) return ['role' => 'ADMIN', 'id' => (int)$admin['id'], 'username' => $admin['username'] ?: $admin['email']];
        if ($customerMatch) return ['role' => 'CUSTOMER', 'id' => (int)$customer['id']];
        return null;
    }
    public function findCustomerByEmail(string $email): ?array {
        $s=$this->db->prepare("SELECT * FROM pelanggan WHERE email=? LIMIT 1");
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }
    public function findCustomer(int $id): ?array {
        $s=$this->db->prepare("SELECT * FROM pelanggan WHERE id=? LIMIT 1");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    public function createCustomer(array $d): int {
        $this->db->beginTransaction();
        try {
            $s=$this->db->prepare("INSERT INTO pelanggan(username,nama,email,no_hp,password) VALUES(?,?,?,?,?)");
            $s->execute([$d['username'],
            $d['nama'],
            $d['email'],
            ($d['no_hp'] ?? '') ?: null,
            password_hash($d['password'],
            PASSWORD_BCRYPT)]);
            $id=(int)$this->db->lastInsertId();
            $s=$this->db->prepare("INSERT INTO membership(pelanggan_id,level,tanggal_gabung) VALUES(?,?,CURDATE())");
            $s->execute([$id,
            'REGULER']);
            $this->db->commit();
            return $id;
        }  catch(Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function updateCustomer(int $id,
    array $d): bool {
        $sql="UPDATE pelanggan SET nama=?,email=?,no_hp=?";
        $params=[$d['nama'],
        $d['email'],
        ($d['no_hp'] ?? '') ?: null];
        if (!empty($d['password'])) {
            $sql.=",password=?";
            $params[]=password_hash($d['password'],
            PASSWORD_BCRYPT);
        }
        $sql.=" WHERE id=?";
        $params[]=$id;
        return $this->db->prepare($sql)->execute($params);
    }
    public function canRequestPasswordReset(int $customerId, int $limit = 3): bool {
        $s = $this->db->prepare("SELECT COUNT(*) FROM password_resets WHERE pelanggan_id=? AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $s->execute([$customerId]);
        return (int) $s->fetchColumn() < max(1, $limit);
    }
    public function createReset(int $id, string $hashedToken): void {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("UPDATE password_resets SET used_at=NOW() WHERE pelanggan_id=? AND used_at IS NULL")->execute([$id]);
            $this->db->prepare("INSERT INTO password_resets(pelanggan_id,token,expired_at) VALUES(?,?,DATE_ADD(NOW(), INTERVAL 1 HOUR))")->execute([$id, $hashedToken]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    public function invalidateReset(string $hashedToken): void {
        $this->db->prepare("UPDATE password_resets SET used_at=NOW() WHERE token=? AND used_at IS NULL")->execute([$hashedToken]);
    }
    public function findValidReset(string $hashedToken): ?array {
        $s=$this->db->prepare("SELECT * FROM password_resets WHERE token=? AND used_at IS NULL AND expired_at>NOW() LIMIT 1");
        $s->execute([$hashedToken]);
        return $s->fetch() ?: null;
    }
    public function resetPassword(int $resetId,
    int $customerId,
    string $password): void {
        $this->db->beginTransaction();
        try {
            // Klaim token secara atomik agar dua request tidak dapat menggunakannya bersama-sama.
            $claim=$this->db->prepare("UPDATE password_resets SET used_at=NOW() WHERE id=? AND pelanggan_id=? AND used_at IS NULL AND expired_at>NOW()");
            $claim->execute([$resetId,$customerId]);
            if ($claim->rowCount()!==1) throw new RuntimeException('Token tidak berlaku.');
            $this->db->prepare("UPDATE pelanggan SET password=? WHERE id=?")->execute([password_hash($password,PASSWORD_BCRYPT),$customerId]);
            $this->db->prepare("UPDATE password_resets SET used_at=NOW() WHERE pelanggan_id=? AND used_at IS NULL")->execute([$customerId]);
            $this->db->commit();
        }  catch(Throwable $e){
            $this->db->rollBack();
            throw $e;
        }
    }
}
