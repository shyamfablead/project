<?php
$username = "";
$password = "";
$error = "";
$result = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["name"] ?? "";
    $password = $_POST["password"] ?? "";

    if($username === "shyam fablead" and $password === "123456"){
        $result = "Login Successful";
    }elseif(empty($username) or empty($password)){
        $error = "Enter your Username and Password";
    }else{
        $error = "Invalid Username or Password.";
    }
}


?>
<!DOCTYPE html>
<html>
<body>
    <form method="post">
        <input type="text" name="name" placeholder="Enter Username">
        <br>
        <input type="password" name="password" placeholder="password">
        <br>
        <button type="submit">submit</button>

    </form>
    <p>
        <?php echo htmlspecialchars($error); ?>
    </p>
    <p>
        <?php echo htmlspecialchars($result); ?>
    </p>
</body>
</html>