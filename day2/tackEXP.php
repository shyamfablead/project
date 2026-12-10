<?php
$age = "";
$error = "";
$result = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $age = $_POST["age"] ?? "";

    if($age < 18){
        $error = "You are not eligible.";
    }else{
        $result = "You are eligible.";
    }

}
?>

<!DOCTYPE html>
<html>
<body>
<form method="POST">
    <input type="number" name="age" placeholder="Enter Your age">
    <button type="submit">Submit</button>
</form>
<p style="color: red;">
    <?php echo htmlspecialchars($error); ?>
</p>
<p style="color: green;">
    <?php echo htmlspecialchars($result); ?>
</p>


</body>
</html>
</body>
</html>