<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../login/login.css">
</head>
<body>
    <main>
        <div class="login-box">
            <h2>Log In</h2>

            <form action="../CRUD/add_movie.php" method="post">
                <label for="">Username</label>
                <input type="text" name="username" id="" placeholder="Username" required><br>

                <label for="">Password</label>
                <input type="password" name="password" id="" placeholder="Password" required><br>

                <button type="submit">Login</button>
            </form>

            <hr>

            <div class="register">
                <p>Don’t have an account?</p>
                <a href="../register/register.php"><button>Registration</button></a>
            </div>
        </div>
    </main>
</body>
</html>