<!DOCTYPE html>
<html>

<body>



<?php
class student{
    public $name;
}

$student = new student();
$student->name = "Rahul";

$student2 = new student();
$student2->name = "Shyam";

echo $student->name . "<br>";
echo $student2->name ;
?>
</body>

</html>