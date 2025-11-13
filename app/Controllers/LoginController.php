<?php
class LoginController extends BaseController {

    private $loginModel;

    public function __construct(){
        $this->model('LoginModel');
        $this->loginModel = new LoginModel;
    }

    public function index(){
        $pageTitle = 'Login';
        return $this->view('frontend.logins.index', [
            'pageTitle' => $pageTitle
        ]);
    }

    public function login(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $pass_md5 = md5($password);
            $user = $this->loginModel->login($username, $pass_md5);

            if ($user){
                $_SESSION['user'] = $user;
                header("Location: http://localhost/DeTaiHTTTDL_TestMap/index.php?controller=addStore&action=showMap");
            } else {
                $error = "Sai tài khoản hoặc mật khẩu!";
                return $this->view('frontend.logins.index', [
                    'error' => $error
                ]);
            }
        }
    }


    
}