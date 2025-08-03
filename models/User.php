<?php

require_once 'BaseModel.php';

class User extends BaseModel {
    public $id;
    public $nama;
    public $email;
    public $role;

    public function __construct($db) {
        parent::__construct($db);
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result) {
            $this->id = $result['id'];
            $this->nama = $result['nama'];
            $this->email = $result['email'];
            $this->role = $result['role'];
            return true;
        }
        return false;
    }
    
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $user_data = $result->fetch_assoc();
            if (password_verify($password, $user_data['password'])) {
                $_SESSION['user_id'] = $user_data['id'];
                $_SESSION['user_role'] = $user_data['role'];
                return true;
            }
        }
        return false;
    }

    public function register($nama, $email, $password) {
        $stmt_check = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) return "Email sudah terdaftar.";

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $hashed_password);
        return $stmt->execute() ? true : "Gagal mendaftar.";
    }

    public static function isLoggedIn() { return isset($_SESSION['user_id']); }
    public static function isAdmin() { return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'; }
}