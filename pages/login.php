<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System - Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-container">

    <h2>Student Management System</h2>

    <form action="../actions/login_action.php" method="POST">

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                placeholder="Enter Username"
                required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required>
        </div>

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>