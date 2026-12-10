
<?php
$name = "";
$email = "";
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (empty($name) || empty($email)) {
        $error = "All fields are required!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    }
    else {
        $result = "Welcome " . htmlspecialchars($name) .
                  "! Your email is " . htmlspecialchars($email);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST">

    <input type="text" name="name"
           placeholder="Enter your name"
           value="<?php echo htmlspecialchars($name); ?>">

    <br><br>

    <input type="email" name="email"
           placeholder="Enter your email"
           value="<?php echo htmlspecialchars($email); ?>">

    <br><br>

    <button type="submit">SUBMIT</button>

</form>

<p style="color:red;">
    <?php echo $error; ?>
</p>

<p style="color:green;">
    <?php echo $result; ?>
</p>

</body>
</html>
