<!DOCTYPE html>
<html>
<body>
<?php

// 1. Create an Interface
interface Details {
    public function showDetails();
}

// 2. Create Product class
class Product implements Details {

    public $name;
    public $price;

    // Constructor
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // Method
    public function showDetails() {
        echo "Product: " . $this->name . "<br>";
        echo "Price: " . $this->price . "<br>";
    }
}

// 3. Create User class
class User implements Details {

    public $username;
    public $email;

    // Constructor
    public function __construct($username, $email) {
        $this->username = $username;
        $this->email = $email;
    }

    // Method
    public function showDetails() {
        echo "Username: " . $this->username . "<br>";
        echo "Email: " . $this->email . "<br>";
    }
}

// 4. Create Product object
$product1 = new Product("Laptop", 50000);

// 5. Create User object
$user1 = new User("Rahul", "rahul@gmail.com");

// 6. Call methods
$product1->showDetails();

echo "<br>";

$user1->showDetails();

?>
</body>
</html>