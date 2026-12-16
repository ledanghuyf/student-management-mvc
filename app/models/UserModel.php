<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT username, role FROM users ORDER BY username ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findByUsername($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT username, role FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function create($username, $password, $role = 'user') {
        $pdo = $this->db->getConnection();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':password', $hash, PDO::PARAM_STR);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function update($username, $role, $password = null) {
        $pdo = $this->db->getConnection();
        if ($password !== null && $password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET role = :role, password = :password WHERE username = :username");
            $stmt->bindValue(':password', $hash, PDO::PARAM_STR);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE username = :username");
        }
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete($username) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        return $stmt->execute();
    }
}