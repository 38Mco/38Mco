<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>login</title>
        <link rel="stylesheet" href="style1.css">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="container">
            <main>
                <section id="login">
                    <form method="POST" action="login" id="loginForm">
                        <h1>Login</h1>
                            <label for="number" class="label">Phone number</label>
                            <input type="number" name="Phone" class="input" id="number">
                            <label for="password" class="label">Password</label>
                            <input type="password" name="Passw" class="input" id="password">
                            <p><a href="resetpwd.html">Forgot password</a></p>
                            <button typ="submit" name="log_in">Login</button>
                            <p>Don't have an account? <a href="signup.php">SignUp</a> here.</p>
                    </form>

                </section>
            </main>

        </div>
    </body>

</html>