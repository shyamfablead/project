<?php
interface Student{
    public function showDetails();
}

class Name implements Student{
    public $name = "";
    public $age = "";

    public function __construct($name, $age){
        $this->name = $name;
        $this->age = $age;
    }

    public function showDetails(){
        echo "Student Name: " . $this->name . "<br>" . "Student Age: " . $this->age;
    }
}
?>
<!DOCTYPE html>
<html>
<body>

<p style="color: green;" title="PHP">
    <?php
    $student1 = new Name("Rahul", "20");
    $student1->showDetails();
    ?>
</p>
</body>
</html>