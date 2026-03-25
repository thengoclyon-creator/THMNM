<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class AccountController {
    private $userModel;
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function login() {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/account/login.php';
    }

    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $categories = $this->categoryModel->getCategories();

            $user = $this->userModel->login($username, $password);

            if ($user) {
                SessionHelper::login($user);
                
                // --- MỚI: Nạp lại giỏ hàng từ Database vào Session khi đăng nhập ---
                $stmt = $this->db->prepare("SELECT product_id, quantity FROM cart WHERE user_id = ?");
                $stmt->execute([$user->id]);
                $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $_SESSION['cart'] = [];
                foreach ($cartItems as $item) {
                    $_SESSION['cart'][$item['product_id']] = ['quantity' => $item['quantity']];
                }
                // -----------------------------------------------------------------

                header('Location: ' . URLROOT . '/Product');
                exit();
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
                include 'app/views/account/login.php';
            }
        }
    }

    public function logout() {
        SessionHelper::logout();
        header('Location: ' . URLROOT . '/Product');
        exit();
    }

    public function register() {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/account/register.php';
    }

    public function processRegister() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $categories = $this->categoryModel->getCategories();

            if ($password !== $confirm_password) {
                $error = "Mật khẩu xác nhận không khớp!";
                include 'app/views/account/register.php';
                return;
            }

            if ($this->userModel->isUsernameExists($username)) {
                $error = "Tên tài khoản này đã được sử dụng!";
                include 'app/views/account/register.php';
                return;
            }

            if ($this->userModel->register($username, $password)) {
                header('Location: ' . URLROOT . '/Account/login?success=registered');
                exit();
            } else {
                $error = "Có lỗi xảy ra khi đăng ký.";
                include 'app/views/account/register.php';
            }
        }
    }
}