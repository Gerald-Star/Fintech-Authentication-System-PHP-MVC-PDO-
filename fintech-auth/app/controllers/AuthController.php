<!---- AutoController---->$_COOKIE

<?php
require_once "../config/database.php";
require_once "../models/User.php";

class AuthController {
    private $user;

    public function __construct() {
        $db = (new Database())->connect();
        $this->user = new User($db);
    }

    public function register() {
        $errors = [];

        $name = trim($_POST['name']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'];

        if (!$name) $errors[] = "Name is required";
        if (!$email) $errors[] = "Valid email required";
        //if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters";
        if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,}$/", $password)) {
    $errors[] = "Password must contain at least 8 characters, including uppercase, lowercase, and a number.";
}

        if ($this->user->findByEmail($email)) {
            $errors[] = "Email already exists";
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            header("Location: /");
            exit;
        }

        $this->user->register($name, $email, $password);
        $_SESSION['success'] = "Account created successfully";
        header("Location: /");
    }
}