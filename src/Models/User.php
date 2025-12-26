<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($firstName, $lastName, $email, $password, $role = 'reader')
    {
        $stmt = $this->pdo->prepare("INSERT INTO users (firstName, lastName, email, password, role) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_BCRYPT), $role]);
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function update($id, $firstName, $lastName, $email, $role)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET firstName = ?, lastName = ?, email = ?, role = ? WHERE id = ?");
        return $stmt->execute([$firstName, $lastName, $email, $role, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
