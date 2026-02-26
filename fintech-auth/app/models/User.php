<!---User Model (PDO + Prepared Statements)-->


<?php

class User {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function register($firstname, $lastname, $email, $password) {
      $sql = "INSERT INTO users (first_name, last_name, email, password)
              VALUES (?, ?, ?, ?)";
              $stmt = $this->db->prepare($sql);

              return $stmt->execute([
                $firstname,
                $lastname,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
              ]);
    }

    public function findByEmail($email) {
      $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
      $stmt->execute([$email]);
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login($email, $password) {
      $user = $this->findByEmail($email);

      if($user && password_verify($password, $user["password"])) {
        return $user;
    }
    return false;

    }
}