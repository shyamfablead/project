<!DOCTYPE html>
<html>
<body>

<?php
// simple array 
/*
$ age = array("shyem", "hello",...)
$ age = ["shyem", "hello",...]
*/
$age = array("sem" => 20, "shyam" => 25);
foreach($age as $x => $y){
    echo $x . ":- " . $y . "<br>";
}

echo "<br><br>";

$oage = ["sem" => 20];

foreach($oage as $a => $b){
    if($b > 30){
        echo "You are not Eligible<br>";
    }else{
        echo "You are Eligible<br>";
    }
}



?>    
</body>
</html>