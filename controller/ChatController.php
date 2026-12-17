<?php
declare(strict_types=1);

/** Chat per pesanan. Polling pendek agar kompatibel dengan shared hosting PHP. */
class ChatController {
    private function customerId(): int {
        $id=(int)($_SESSION['customer_id']??0);
        $customer=$id ? (new AuthModel())->findCustomer($id) : null;
        if (!$customer || $customer['status']!=='AKTIF') {
            if ($this->isAjax()) $this->json(['ok'=>false,'message'=>'Sesi pelanggan berakhir. Masuk kembali.'],401);
            redirect(APP_URL.'/index.php?r=landing&login=1');
        }
        return $id;
    }
    private function adminGuard(): void {
        if (empty($_SESSION['admin_id'])) {
            if ($this->isAjax()) $this->json(['ok'=>false,'message'=>'Sesi admin berakhir. Masuk kembali.'],401);
            redirect(APP_URL.'/index.php?r=landing&login=1');
        }
    }
    private function isAjax(): bool {
        return !empty($_POST['ajax']) || str_contains((string)($_SERVER['HTTP_ACCEPT']??''),'application/json');
    }
    private function json(array $data,int $code=200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private, max-age=0');
        echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
    private function findThread(int $id,?int $cid): array {
        $thread=(new ChatModel())->thread($id);
        if (!$thread || ($cid!==null && (int)$thread['pelanggan_id']!==$cid)) {
            if ($this->isAjax()) $this->json(['ok'=>false,'message'=>'Ruang chat tidak ditemukan.'],404);
            http_response_code(404); exit('Ruang chat tidak ditemukan.');
        }
        return $thread;
    }
    public function index(): void {
        $cid=$this->customerId();
        $threads=(new ChatModel())->threadsForCustomer($cid);
        require BASE_PATH.'/view/chat/index.php';
    }
    public function adminIndex(): void {
        $this->adminGuard();
        $threads=(new ChatModel())->allThreads();
        require BASE_PATH.'/view/admin/chat.php';
    }
    private function openThread(bool $admin): void {
        if ($admin) { $this->adminGuard(); $cid=null; } else $cid=$this->customerId();
        $chat=new ChatModel();
        $threadId=(int)($_GET['id']??0);
        $orderId=(int)($_GET['order']??0);
        if (!$threadId && $orderId) {
            $order=$admin ? (new OrderModel())->adminOrderDetail($orderId) : (new OrderModel())->customerOrder($orderId,$cid);
            if (!$order) {
                flash('error','Pesanan tidak ditemukan.');
                redirect(APP_URL.'/index.php?r='.($admin?'admin/orders':'order/history'));
            }
            $threadId=(int)$chat->threadForOrder($orderId,(int)$order['pelanggan_id'])['id'];
            redirect(APP_URL.'/index.php?r='.($admin?'admin/chat-thread':'chat/thread').'&id='.$threadId);
        }
        $thread=$this->findThread($threadId,$cid);
        $messages=$chat->messages($threadId);
        $last=$messages ? (int)end($messages)['id'] : 0;
        // Fragment is marked read by the first poll after it is mounted.
        if (!empty($_GET['fragment']) && $this->isAjax()) {
            ob_start();
            require BASE_PATH.($admin?'/view/chat/_conversation_admin.php':'/view/chat/_conversation_customer.php');
            $this->json(['ok'=>true,'threadId'=>$threadId,'html'=>ob_get_clean()]);
        }
        $chat->markRead($threadId,$admin?'ADMIN':'PELANGGAN',$last);
        $threads=$admin?$chat->allThreads():$chat->threadsForCustomer($cid);
        require BASE_PATH.($admin?'/view/admin/chat_thread.php':'/view/chat/thread.php');
    }
    public function thread(): void { $this->openThread(false); }
    public function adminThread(): void { $this->openThread(true); }

    private function postMessage(bool $admin): void {
        if ($admin) { $this->adminGuard(); $cid=null; } else $cid=$this->customerId();
        verify_csrf();
        $id=(int)($_POST['thread_id']??0);
        $this->findThread($id,$cid);
        $ajax=$this->isAjax();
        // Session lock tidak perlu ditahan selama query DB; identitas sudah diperiksa.
        if ($ajax && session_status()===PHP_SESSION_ACTIVE) session_write_close();
        try {
            $message=$_POST['isi']??'';
            if (!is_string($message)) throw new RuntimeException('Pesan tidak valid.');
            $messageId=(new ChatModel())->send($id,$admin?'ADMIN':'PELANGGAN',$message);
            if ($ajax) $this->json(['ok'=>true,'id'=>$messageId]);
        } catch(Throwable $e) {
            if ($e instanceof PDOException) error_log('[Chat send] '.$e->getMessage());
            $error=$e instanceof PDOException?'Pesan tidak dapat disimpan. Coba lagi.':$e->getMessage();
            if ($ajax) $this->json(['ok'=>false,'message'=>$error],422);
            flash('error',$error);
        }
        redirect(APP_URL.'/index.php?r='.($admin?'admin/chat-thread':'chat/thread').'&id='.$id);
    }
    public function send(): void { $this->postMessage(false); }
    public function adminSend(): void { $this->postMessage(true); }

    private function fetchMessages(bool $admin): void {
        if ($admin) { $this->adminGuard(); $cid=null; } else $cid=$this->customerId();
        $id=(int)($_GET['id']??0);
        $thread=$this->findThread($id,$cid);
        if (session_status()===PHP_SESSION_ACTIVE) session_write_close();
        $chat=new ChatModel();
        $after=max(0,(int)($_GET['after']??0));
        $reader=$admin?'ADMIN':'PELANGGAN';
        $messages=$chat->messages($id,$after);
        $last=$messages?(int)end($messages)['id']:$after;
        $chat->markRead($id,$reader,$last);
        foreach ($messages as &$m) {
            $m['html']=chat_message_html((string)$m['isi']);
            $m['jam']=date('d M H:i',(int)$m['created_epoch']);
        }
        unset($m);
        $this->json(['ok'=>true,'messages'=>$messages,'readThrough'=>$chat->readThrough($id,$reader),'orderStatus'=>(string)$thread['status_pesanan'],'orderLabel'=>order_status_label((string)$thread['status_pesanan'])]);
    }
    public function fetch(): void { $this->fetchMessages(false); }
    public function adminFetch(): void { $this->fetchMessages(true); }

    private function inbox(bool $admin): void {
        if ($admin) { $this->adminGuard(); $cid=null; } else $cid=$this->customerId();
        if (session_status()===PHP_SESSION_ACTIVE) session_write_close();
        $chat=new ChatModel();
        $result=['ok'=>true,'unread'=>$admin?$chat->unreadForAdmin():$chat->unreadForCustomer($cid)];
        if (!empty($_GET['inbox'])) {
            $threads=$admin?$chat->allThreads():$chat->threadsForCustomer($cid);
            $activeId=max(0,(int)($_GET['active']??0));
            ob_start();
            require BASE_PATH.'/view/chat/_inbox_items.php';
            $result['html']=ob_get_clean();
            $result['count']=count($threads);
        }
        $this->json($result);
    }
    public function adminUnread(): void { $this->inbox(true); }
    public function unread(): void { $this->inbox(false); }
}
