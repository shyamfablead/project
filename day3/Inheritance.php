<!DOCTYPE html>
<html>
<body>

<?php
 
class Animal{
    public function eat(){
        echo "Eating<br>";
    }
}
class Dog extends Animal{
    public function bark(){
        echo "Woof";
    }
}

$dog = new Dog();

$dog->eat();
$dog->bark();



?>

</body>
</html>