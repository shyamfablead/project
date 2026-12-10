<!DOCTYPE html>
<html>
<body>

<form action="" method="POST">
    <input type="text" name="name" placeholder="Enter Your Full Name" required>
    <button type="submit">SUBMIT</button>
</form>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];

    echo "Welcome to " . htmlspecialchars($name);

}

?>


</body>
</html>