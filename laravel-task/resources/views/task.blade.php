<!DOCTYPE html>
<head>
    <title>Task</title>
</head>
<body>
    <form action="/students" method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="text" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" maxlength="8" required>
        <input type="submit" value="Submit">
    </form>
</body>