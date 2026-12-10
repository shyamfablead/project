<!DOCTYPE html>
<html>
<body>

<?php

for($x = 0; $x <= 10; $x++){
    echo $x . ", ";
}

echo "<br><br>";

$y = 0;

while($y <= 10){
    echo ($y * 5) . ", ";
    $y++;
}

echo "<br><br>";

$z = 5;
do{
    echo $z . " ";
    $z++;
}while($z < 4);

?>    
</body>
</html>