<?php

class Borrow
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($readerId, $bookId, $borrowDate = null)
    {
        $borrowDate = $borrowDate ?? date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare("INSERT INTO borrows (readerId, bookId, borrowDate) VALUES (?, ?, ?)");
        return $stmt->execute([$readerId, $bookId, $borrowDate]);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM borrows WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM borrows ORDER BY borrowDate DESC");
        return $stmt->fetchAll();
    }

    public function getByReader($readerId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM borrows WHERE readerId = ? ORDER BY borrowDate DESC");
        $stmt->execute([$readerId]);
        return $stmt->fetchAll();
    }

    public function markAsReturned($borrowId)
    {
        $returnDate = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare("UPDATE borrows SET returnDate = ? WHERE id = ?");
        return $stmt->execute([$returnDate, $borrowId]);
    }
}
