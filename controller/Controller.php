<?php
include_once("model/Model.php");
class Controller {
    public $model;
    public function __construct(){
        $this->model = new Model();
    }

    public function invoke(){

        if(isset($_GET["action"]) && $_GET['action'] == "login"){
            include "view/login.php";
            return;
        }
        if(isset($_GET["action"]) && $_GET['action'] == "login-request"){
            echo $_POST["email"];
            echo $_POST["password"];
            return;
        }

         // Show Add Book Form
        if (isset($_GET['action']) && $_GET['action'] == "addBook") {
            include "view/addbook.php";
            return;
        }

        // Store Book
        if (isset($_GET['action']) && $_GET['action'] == "storeBook") {
            $title = $_POST['title'];
            $author = $_POST['author'];
            $description = $_POST['description'];

            $this->model->addBook($title, $author, $description);

            // redirect back to list
            header("Location: index.php");
            exit;
        }

        if(!isset($_GET['book'])){
            $books = $this->model->getBookList();
            include "view/booklist.php";
        }else{
            $book = $this->model->getBook($_GET['book']);
            include 'view/abook.php';
        }
    }
}

?>