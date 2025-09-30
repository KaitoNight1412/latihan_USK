<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="../register/register.css">
</head>
<body>
    <main>
        <div class="login-box">
            <h2>Registration</h2>

            <form action="proses_register.php" method="post">
                <label for="Username"></label>
                <input type="text" name="username" id="" placeholder="Username" required><br>

                <label for="">Email</label>
                <input type="email" name="email" id="" placeholder="Email" required><br>

                <label for="">Password</label>
                <input type="password" name="password" id="" placeholder="Password" required><br>

                <button type="submit">Login</button>
            </form>

            <hr>

            <div class="register">
                <p>Already have an account?</p>
                <a href="../login/login.php"><button>Login</button></a>
            </div>
        </div>
    </main>
</body>
</html>