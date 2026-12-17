<?php
/**
 * Warung Maem Jadoel
 * Front Controller - Lazy Initialization
 */

try {
	require_once __DIR__ . '/config/app.php';
    $route = (string) ($_GET['r'] ?? 'landing');
    // Reject invalid browser POSTs before constructing a database-backed controller.
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') verify_csrf();

    // Semua URL admin (termasuk chat dan ulasan) memakai pemeriksaan role yang sama.
    if (str_starts_with($route, 'admin/')) {
        if (empty($_SESSION['admin_id'])) {
            if (!empty($_SESSION['customer_id'])) {
                http_response_code(403);
                exit('Akses hanya untuk administrator.');
            }
            redirect(APP_URL.'/index.php?r=landing&login=1');
        }
        if (!(new AuthModel())->findAdmin((int)$_SESSION['admin_id'])) {
            unset($_SESSION['admin_id'], $_SESSION['username']);
            redirect(APP_URL.'/index.php?r=landing&login=1');
        }
    }
    $customerRoute = $route === 'chat' || $route === 'auth/profile';
    foreach (['order/', 'customer/', 'cart/', 'chat/', 'review/'] as $prefix) {
        if (str_starts_with($route, $prefix)) $customerRoute = true;
    }
    if ($customerRoute && !empty($_SESSION['admin_id'])) {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            http_response_code(403);
            exit('Akun administrator tidak dapat melakukan transaksi pelanggan.');
        }
        redirect(APP_URL.'/index.php?r=admin/dashboard');
    }

    switch ($route) {

        case 'info/reviews':
            $review = new ReviewController();
            $review->publicPage();
            break;

        case 'info/promo':
        case 'info/about':
        case 'info/faq':
        case 'info/location':
        case 'info/blog':
        case 'info/article':
        case 'info/terms':
        case 'info/privacy':
            require BASE_PATH.'/view/info/content.php';
            break;
        case 'customer/wishlist':
        case 'customer/wishlist-add':
        case 'customer/wishlist-remove':
        case 'customer/wishlist-cart':
            // Wishlist pelanggan tidak digunakan; arahkan ke katalog menu.
            redirect(APP_URL.'/index.php?r=order/menu');
            break;
        case 'customer/returns':
            (new AdditionalController())->returns();
            break;
        case 'customer/request-return':
            (new AdditionalController())->requestReturn();
            break;
        case 'admin/returns':
            (new AdditionalController())->adminReturns();
            break;
        case 'admin/blog':
            (new AdminBlogController())->index();
            break;
        case 'admin/blog-save':
            (new AdminBlogController())->save();
            break;
        case 'admin/blog-delete':
            (new AdminBlogController())->delete();
            break;
        case 'admin/update-return':
            (new AdditionalController())->updateReturn();
            break;
        case 'admin/crm':
            (new AdditionalController())->crm();
            break;

        case 'public/menu':
            require BASE_PATH.'/view/public/menu.php';
            break;

        case 'landing':
            require BASE_PATH . '/view/landing.php';
            break;

        case 'auth/register':
            $auth = new AuthController(new AuthModel());
            $auth->register();
            break;

        case 'auth/login':
            $auth = new AuthController(new AuthModel());
            $auth->login();
            break;

        case 'auth/admin-login':
            $auth = new AuthController(new AuthModel());
            $auth->adminLogin();
            break;

        case 'auth/logout':
            $auth = new AuthController(new AuthModel());
            $auth->logout();
            break;

        case 'auth/admin-logout':
            $auth = new AuthController(new AuthModel());
            $auth->adminLogout();
            break;

        case 'auth/profile':
            $auth = new AuthController(new AuthModel());
            $auth->profile();
            break;

        case 'auth/forgot':
            $auth = new AuthController(new AuthModel());
            $auth->forgot();
            break;

        case 'auth/reset':
            $auth = new AuthController(new AuthModel());
            $auth->reset();
            break;

        case 'order/menu':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(
                    Database::connection(),
                    new RewardModel()
                )
            );
            $orders->menu();
            break;

        case 'order/create':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->create();
            break;

        case 'order/checkout':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->checkout();
            break;

        case 'order/apply-voucher':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->applyVoucher();
            break;

        case 'order/remove-voucher':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->removeVoucher();
            break;

        case 'order/status':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->status();
            break;

        case 'order/qris-image':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->qrisImage();
            break;


        case 'order/history':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->history();
            break;

        case 'order/detail':
            $orders = new OrderController(
                new MenuModel(),
                new OrderModel(),
                new RewardService(Database::connection(), new RewardModel())
            );
            $orders->detail();
            break;

        case 'order/cancel':
            $orders = new OrderController(new MenuModel(), new OrderModel(), new RewardService(Database::connection(), new RewardModel()));
            $orders->cancel();
            break;

        case 'customer/address':
            $customer = new CustomerController();
            $customer->address();
            break;

        case 'customer/save-address':
            $customer = new CustomerController();
            $customer->saveAddress();
            break;

        case 'customer/delete-address':
            $customer = new CustomerController();
            $customer->deleteAddress();
            break;

        case 'customer/primary-address':
            $customer = new CustomerController();
            $customer->setPrimaryAddress();
            break;

        case 'customer/cart':
            $customer = new CustomerController();
            $customer->cart();
            break;

        case 'cart/add':
            $customer = new CustomerController();
            $customer->cartAdd();
            break;

        case 'cart/update':
            $customer = new CustomerController();
            $customer->cartUpdate();
            break;

        case 'cart/remove':
            $customer = new CustomerController();
            $customer->cartRemove();
            break;

        case 'chat':
            $chat = new ChatController();
            $chat->index();
            break;

        case 'chat/thread':
            $chat = new ChatController();
            $chat->thread();
            break;

        case 'chat/send':
            $chat = new ChatController();
            $chat->send();
            break;

        case 'chat/fetch':
            $chat = new ChatController();
            $chat->fetch();
            break;

        case 'admin/chat':
            $chat = new ChatController();
            $chat->adminIndex();
            break;

        case 'admin/chat-thread':
            $chat = new ChatController();
            $chat->adminThread();
            break;

        case 'admin/chat-send':
            $chat = new ChatController();
            $chat->adminSend();
            break;

        case 'admin/chat-fetch':
            $chat = new ChatController();
            $chat->adminFetch();
            break;

        case 'chat/unread':
            (new ChatController())->unread();
            break;

        case 'admin/chat-unread':
            $chat = new ChatController();
            $chat->adminUnread();
            break;

        case 'review/create':
            $review = new ReviewController();
            $review->create();
            break;

        case 'review/mine':
            $review = new ReviewController();
            $review->mine();
            break;

        case 'admin/review-status':
            $review = new ReviewController();
            $review->setStatus();
            break;

        case 'admin/dashboard':
            $admin = new AdminController();
            $admin->dashboard();
            break;

        case 'admin/orders':
            $admin = new AdminOrderController();
            $admin->orders();
            break;

        case 'admin/confirm-ongkir':
            $admin = new AdminOrderController();
            $admin->confirmOngkir();
            break;

        case 'admin/set-courier':
            $admin = new AdminOrderController();
            $admin->setCourier();
            break;

        case 'admin/running':
            $admin = new AdminOrderController();
            $admin->runningJson();
            break;

        case 'admin/order-detail':
            $admin = new AdminOrderController();
            $admin->orderDetail();
            break;


        case 'admin/confirm-payment':
            $admin = new AdminOrderController();
            $admin->confirmPayment();
            break;

        case 'admin/confirm-cash':
            $admin = new AdminOrderController();
            $admin->confirmCash();
            break;


        case 'admin/status':
            $admin = new AdminOrderController();
            $admin->status();
            break;

        case 'admin/bonuses':
            $admin = new AdminCustomerController();
            $admin->bonuses();
            break;

        case 'admin/save-bonus':
            $admin = new AdminCustomerController();
            $admin->saveBonus();
            break;

        case 'admin/delete-bonus':
            $admin = new AdminCustomerController();
            $admin->deleteBonus();
            break;

        case 'admin/save-reward-settings':
            (new AdminCustomerController())->saveRewardSettings();
            break;

        case 'admin/finance':
            $admin = new AdminFinanceController();
            $admin->finance();
            break;

        case 'admin/upload-qris':
            $admin = new AdminStoreController();
            $admin->uploadQris();
            break;

        case 'admin/add-finance':
            $admin = new AdminFinanceController();
            $admin->addFinance();
            break;

        case 'admin/inventory':
            $admin = new AdminProductController();
            $admin->inventory();
            break;

        case 'admin/operations':
            $admin = new AdminStoreController();
            $admin->operations();
            break;

        case 'admin/save-expense':
            $admin = new AdminFinanceController();
            $admin->saveExpense();
            break;

        case 'admin/delete-expense':
            $admin = new AdminFinanceController();
            $admin->deleteExpense();
            break;

        case 'admin/store-settings':
            (new AdminStoreController())->storeSettings();
            break;

        case 'admin/save-store':
            $admin = new AdminStoreController();
            $admin->saveStore();
            break;

        case 'admin/save-recipe':
            $admin = new AdminProductController();
            $admin->saveRecipe();
            break;

        case 'admin/save-voucher':
            $admin = new AdminProductController();
            $admin->saveVoucher();
            break;

        case 'admin/delete-voucher':
            $admin = new AdminProductController();
            $admin->deleteVoucher();
            break;

        case 'admin/adjust-stock':
            $admin = new AdminProductController();
            $admin->adjustStock();
            break;

        case 'admin/save-bahan':
            $admin = new AdminProductController();
            $admin->saveBahan();
            break;

        case 'admin/delete-bahan':
            $admin = new AdminProductController();
            $admin->deleteBahan();
            break;

        case 'admin/archive-bahan':
            $admin = new AdminProductController();
            $admin->archiveBahan();
            break;

        case 'admin/restore-bahan':
            $admin = new AdminProductController();
            $admin->restoreBahan();
            break;

        case 'admin/discard-expired-bahan':
            $admin = new AdminProductController();
            $admin->discardExpiredBahan();
            break;

        case 'admin/add-bahan-stock':
            $admin = new AdminProductController();
            $admin->addBahanStock();
            break;

        case 'admin/cancel-purchase':
            $admin = new AdminProductController();
            $admin->cancelPurchase();
            break;

        case 'admin/menu':
            $admin = new AdminProductController();
            $admin->menu();
            break;

        case 'admin/save-menu':
            $admin = new AdminProductController();
            $admin->saveMenu();
            break;

        case 'admin/delete-menu':
            $admin = new AdminProductController();
            $admin->deleteMenu();
            break;

        case 'admin/hard-delete-menu':
            $admin = new AdminProductController();
            $admin->hardDeleteMenu();
            break;

        case 'admin/restore-menu':
            $admin = new AdminProductController();
            $admin->restoreMenu();
            break;

        case 'admin/save-category':
            $admin = new AdminProductController();
            $admin->saveCategory();
            break;

        case 'admin/delete-category':
            $admin = new AdminProductController();
            $admin->deleteCategory();
            break;

        case 'admin/save-topping':
            $admin = new AdminProductController();
            $admin->saveTopping();
            break;

        case 'admin/delete-topping':
            $admin = new AdminProductController();
            $admin->deleteTopping();
            break;

        case 'admin/tables':
            $admin = new AdminStoreController();
            $admin->tables();
            break;

        case 'admin/customers':
            $admin = new AdminCustomerController();
            $admin->customers();
            break;

        case 'admin/toggle-customer':
            $admin = new AdminCustomerController();
            $admin->toggleCustomer();
            break;

        case 'admin/add-table':
            $admin = new AdminStoreController();
            $admin->addTable();
            break;

        case 'admin/edit-table':
            $admin = new AdminStoreController();
            $admin->editTable();
            break;

        case 'admin/delete-table':
            $admin = new AdminStoreController();
            $admin->deleteTable();
            break;

        case 'admin/toggle-table':
            $admin = new AdminStoreController();
            $admin->toggleTable();
            break;

        case 'admin/export':
            $admin = new AdminFinanceController();
            $admin->export();
            break;

        default:
            http_response_code(404);
            $title = '404';
            require BASE_PATH . '/view/errors/404.php';
            break;
    }

 } catch (Throwable $e) {

    if (!headers_sent()) {
        http_response_code(500);
    }
    error_log(
        '[Warung Maem Jadoel] ' . $e->getMessage() .
        ' in ' . $e->getFile() . ':' . $e->getLine() .
        "\nStack Trace: " . $e->getTraceAsString()
    );

    $isDebug = (($_ENV['APP_DEBUG'] ?? '0') === '1');
    $message = $e->getMessage();
    $isSetupError = str_contains($message, 'Konfigurasi database belum lengkap')
        || str_contains($message, 'Koneksi ke database gagal');
    if ($isDebug) {
        echo '<h2>ERROR PHP APLIKASI (MODE DEBUG)</h2><pre>';
        echo htmlspecialchars(
            $e->getMessage() . "\nFile: " . $e->getFile() .
            "\nLine: " . $e->getLine() . "\n\\n" . $e->getTraceAsString(),
            ENT_QUOTES, 'UTF-8'
        );
        echo '</pre>';
    } elseif ($isSetupError) {
        echo '<main style="max-width:720px;margin:48px auto;padding:24px;font-family:system-ui;line-height:1.6">';
        echo '<h1>Konfigurasi database belum siap.</h1>';
        echo '<p>Buat file <code>.env</code> dari <code>.env.example</code>, lalu isi nilai berikut persis seperti di panel hosting:</p>';
        echo '<ul><li><code>DB_HOST</code> (contoh: sqlXXX.infinityfree.com)</li>';
        echo '<li><code>DB_NAME</code> (contoh: if0_XXXXXXXX_maem)</li>';
        echo '<li><code>DB_USER</code> (contoh: if0_XXXXXXXX)</li>';
        echo '<li><code>DB_PASS</code> (password database)</li></ul>';
        echo '<p>Import juga <code>database/database.sql</code> ke database tersebut melalui phpMyAdmin.</p>';
        echo '<p>Setelah itu muat ulang halaman ini.</p>';
        echo '</main>';
    } else {
        echo '<main style="max-width:720px;margin:48px auto;padding:24px;font-family:system-ui">';
        echo '<h1>Website sedang mengalami kendala.</h1>';
        echo '<p>Silakan coba kembali beberapa saat lagi. Jika Anda pengelola website, periksa konfigurasi database dan error log hosting.</p>';
        echo '</main>';
    }
}
