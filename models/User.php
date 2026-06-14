<?php

class User {
    public function __construct(private mysqli $conn) {}

    /* 
     * Find user by email
     */
    public function findByEmail($email, $password) 
    {
        $stmt = $this->conn->prepare(
            "SELECT * from users WHERE email = ? AND deleted_at IS NULL"    
        );

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /* 
     * Register
     */
    public function register($email, $name, $password) 
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("
            INSERT INTO users (email, name, password)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $email, $name, $hashedPassword);

        return $stmt->execute();
    }
}

?>