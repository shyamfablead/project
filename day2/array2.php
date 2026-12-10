<!DOCTYPE html>
<html>
<body>

<?php
$subject = array("math","GK", "sic", "account");
$subject[] = "hindi";
//$subject += ["hindi"];
foreach($subject as $a){
    echo $a . ", ";
}
echo "<br><br>";

$mraks = array("math" => 56,"GK" => 60);
$mraks["hindi"] = 75;

foreach($mraks as $a => $b){
    echo $a . ": " . $b . "<br>";
} 
?>
</body>
</html>