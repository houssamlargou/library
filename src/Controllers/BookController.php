<?php
session_start();

require_once __DIR__ . '/../Models/Book.php';
require_once __DIR__ . '/../Helpers/Validation.php';

class BookController
{
    private $bookModel;

    public function __construct($pdo)
    {
        $this->bookModel = new Book($pdo);
    }

    public function list()
    {
        $books = $this->bookModel->getAll();
        require __DIR__ . '/../../views/books/list.php';
    }

    public function detail($id)
    {
        $book = $this->bookModel->findById($id);
        if (!$book) {
            header("HTTP/1.0 404 Not Found");
            require __DIR__ . '/../../views/errors/404.php';
            exit;
        }
        require __DIR__ . '/../../views/books/detail.php';
    }

    public function create($data)
    {
        $title = trim($data['title'] ?? '');
        $author = trim($data['author'] ?? '');
        $year = trim($data['year'] ?? '');
        $status = $data['status'] ?? 'available';

        if (!Validation::required($title) || !Validation::required($author) || !Validation::required($year)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            return false;
        }

        if (!is_numeric($year)) {
            $_SESSION['error'] = "Année invalide.";
            return false;
        }

        if ($this->bookModel->create($title, $author, $year, $status)) {
            $_SESSION['success'] = "Livre ajouté avec succès.";
            header("Location: index.php?page=books");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de l'ajout du livre.";
            return false;
        }
    }

    public function update($id, $data)
    {
        $title = trim($data['title'] ?? '');
        $author = trim($data['author'] ?? '');
        $year = trim($data['year'] ?? '');
        $status = $data['status'] ?? 'available';

        if (!Validation::required($title) || !Validation::required($author) || !Validation::required($year)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            return false;
        }

        if (!is_numeric($year)) {
            $_SESSION['error'] = "Année invalide.";
            return false;
        }

        if ($this->bookModel->update($id, $title, $author, $year, $status)) {
            $_SESSION['success'] = "Livre mis à jour avec succès.";
            header("Location: index.php?page=books");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour du livre.";
            return false;
        }
    }

    public function delete($id)
    {
        if ($this->bookModel->delete($id)) {
            $_SESSION['success'] = "Livre supprimé avec succès.";
            header("Location: index.php?page=books");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du livre.";
            return false;
        }
    }
}
