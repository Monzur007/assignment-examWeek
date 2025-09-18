<?php

class Movie {
    private $title;
    private $availableCopies;

    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    public function rentMovie() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            echo "Rented a copy of '{$this->title}'.\n";
        } else {
            echo "Sorry, no copies of '{$this->title}' are available.\n";
        }
    }

    public function returnMovie() {
        $this->availableCopies++;
        echo "Returned a copy of '{$this->title}'.\n";
    }
}

class Customer {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }

    public function rentMovie($movie) {
        echo "{$this->name} is renting '{$movie->getTitle()}'\n";
        $movie->rentMovie();
    }

    public function returnMovie($movie) {
        echo "{$this->name} is returning '{$movie->getTitle()}'\n";
        $movie->returnMovie();
    }
}

$movie1 = new Movie("Jailer", 8);
$movie2 = new Movie("Tandob", 2);

$customer1 = new Customer("Monzur");
$customer2 = new Customer("Sumon");

$customer1->rentMovie($movie1); 
$customer2->rentMovie($movie2);  

echo "Available Copies of '{$movie1->getTitle()}': {$movie1->getAvailableCopies()}\n";
echo "Available Copies of '{$movie2->getTitle()}': {$movie2->getAvailableCopies()}\n";

?>