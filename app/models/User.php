<?php
require_once __DIR__ . '/../core/Database.php';

class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_user = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($data) {
        $query = "INSERT INTO " . $this->table . " (first_name, last_name, email, password) VALUES (:first_name, :last_name, :email, :password)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $passwordHash);
        return $stmt->execute();
    }

    public function updateProfile($id, $data) {
        $sql = "UPDATE " . $this->table . " SET first_name = :first_name, last_name = :last_name";
        $params = [
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':id' => $id
        ];
        if (!empty($data['password'])) {
            $sql .= ", password = :password";
            $params[':password'] = $data['password'];
        }
        if (!empty($data['profile_photo'])) {
            $sql .= ", profile_photo = :profile_photo";
            $params[':profile_photo'] = $data['profile_photo'];
        }
        $sql .= " WHERE id_user = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
}
?>