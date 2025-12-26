<?php

class Book
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($title, $author, $year, $status = 'available')
    {
        $stmt = $this->pdo->prepare("INSERT INTO books (title, author, year, status) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$title, $author, $year, $status]);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM books ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function update($id, $title, $author, $year, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE books SET title = ?, author = ?, year = ?, status = ? WHERE id = ?");
        return $stmt->execute([$title, $author, $year, $status, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function changeStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE books SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getAvailable()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE status = 'available' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
