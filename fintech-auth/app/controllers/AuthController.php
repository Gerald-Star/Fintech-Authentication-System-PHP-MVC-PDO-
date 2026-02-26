<!---- AutoController---->

<?php
require_once "../config/database.php";
require_once "../models/User.php";

class AuthController {
    private $user;

    public function __construct() {
        session_start();
        $db = (new Database())->connect();
        $this->user = new User($db);
    }

    public function register() {
        $errors = [];

        $firstname = trim($_POST['fName'] ?? '');
        $lastname = trim($_POST['lName'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';


        // Firstname validation
        if (empty($firstname) || strlen ($firstname) < 2){
            $errors[] = 'First name must be at least 2 characters';
        }

        // Lastname validation
        if (empty($lastname) || strlen ($lastname) < 2){
            $errors[] = 'Last name must be at least 2 characters';
        }

        // Email validation

        if(!filter_var ($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = 'invalid email format';
        }

        // Email exist check

        if($this->user->findByEmail($email)){
            $errors[] = "VERIFICATION_FAILED - Email already exist";
        }

        // Strong password validation

        if(!preg_match("/^(?=.*[A-Z](?=.*[a-z]) (?=.*[0-9].{8,}$/", $password )){
            $errors[] = "Password must be 8+ characters with uppercase, lowercase and number.";
        }

        // Strong password enforcement
        if ($password !== $confirm_password){ 
            $errors[] = "Password do not match";
       
        }

         if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header("Location: /");
            exit;
        }

        $this->user->register($firstname, $lastname, $email, $password);

        $_SESSION['success'] = "Registration successful. Please login.";
        header("Location: /");
        exit;
    }

    public function login() {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['errors'] = ["Invalid email format."];
            header("Location: /");
            exit;
        }

        $user = $this->user->login($email, $password);

        if (!$user) {
            $_SESSION['errors'] = ["Invalid email or password."];
            header("Location: /");
            exit;
        }

        $_SESSION['user'] = $user;

        // Redirect to homepage.php
        header("Location: /homepage.php");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: /");
        exit;
    }
}



        