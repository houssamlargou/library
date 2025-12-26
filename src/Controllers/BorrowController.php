<?php
session_start();

require_once __DIR__ . '/../Models/Borrow.php';
require_once __DIR__ . '/../Models/Book.php';
require_once __DIR__ . '/../../config/database.php';

class BorrowController
{
    private $borrowModel;
    private $bookModel;

    public function __construct($pdo)
    {
        $this->borrowModel = new Borrow($pdo);
        $this->bookModel = new Book($pdo);
    }

    public function list()
    {
        $userRole = $_SESSION['role'] ?? 'guest';
        $userId = $_SESSION['user_id'] ?? null;

        if ($userRole === 'admin') {
            $borrows = $this->borrowModel->getAll();
        } elseif ($userRole === 'reader' && $userId) {
            $borrows = $this->borrowModel->getByReader($userId);
        } else {
            echo "Accès refusé.";
            exit;
        }

        require __DIR__ . '/../../views/borrows/list.php';
    }

    public function borrowBook($readerId, $bookId)
    {
        $book = $this->bookModel->findById($bookId);
        if (!$book || $book['status'] === 'borrowed') {
            $_SESSION['error'] = "Livre indisponible.";
            return false;
        }

        if ($this->borrowModel->create($readerId, $bookId)) {
            $this->bookModel->changeStatus($bookId, 'borrowed');
            $_SESSION['success'] = "Livre emprunté avec succès.";
            header("Location: index.php?page=borrows");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de l'emprunt.";
            return false;
        }
    }

    public function returnBook($borrowId)
    {
        $borrow = $this->borrowModel->findById($borrowId);
        $userRole = $_SESSION['role'] ?? 'guest';
        $userId = $_SESSION['user_id'] ?? null;

        if (!$borrow) {
            $_SESSION['error'] = "Emprunt introuvable.";
            return false;
        }

        if ($userRole !== 'admin' && $borrow['readerId'] != $userId) {
            $_SESSION['error'] = "Accès refusé.";
            return false;
        }

        if ($this->borrowModel->markAsReturned($borrowId)) {
            $this->bookModel->changeStatus($borrow['bookId'], 'available');
            $_SESSION['success'] = "Livre retourné avec succès.";
            header("Location: index.php?page=borrows");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors du retour du livre.";
            return false;
        }
    }
}