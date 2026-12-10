<?php
$name = "";
$error = "";
$result = "";
if($_SERVER["REQUEST_METHOD"] == "GET"){
    $name = $_GET["name"] ?? "";

    if(empty($name)){
        $error = "Please enter your name.";
    }else{
        $result = "Hello " . $name . ", Welcome to PHP.";
    }
}
?>


<!DOCTYPE html>
<html>
<body>

<form method="GET">
    <input type="text" name="name" placeholder="Enter your Fullname">
    <button type="submit">submit</button>
</form>

<p style="color: red;">
    <?php echo htmlspecialchars($error); ?>
</p>
<p style="color: green;">
    <?php echo htmlspecialchars($result); ?>
</p>


</body>
</html>

