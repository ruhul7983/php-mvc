<?php
include_once("model/book.php");

class Model {
    private $conn;
    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "test");

        if ($this->conn->connect_error) {
            die("DB Connection failed: " . $this->conn->connect_error);
        }
    }
    public function getBookList() {
        $sql = "SELECT * FROM books";
        $result = $this->conn->query($sql);

        $books = [];

        while ($row = $result->fetch_assoc()) {
            $books[$row['title']] = new Book(
                $row['title'],
                $row['author'],
                $row['description']
            );
        }

        return $books;
    }

    public function getBook($title) {
        //We used getBookList() function to manipulate data
        $allBooks = $this->getBookList();
        return $allBooks[$title]; 
    }

    public function addBook($title, $author, $description) {

    $sql = "INSERT INTO books (title, author, description) 
            VALUES ('$title', '$author', '$description')";

    return $this->conn->query($sql);
    }

}
?>
