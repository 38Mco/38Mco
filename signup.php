<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>singup</title>
        <link rel="stylesheet" href="style1.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    </head>

    <body>
        <div class="container">
            <main >
                <section id="singup">
                   
                    <form method="POST" action="signup.php" id="singupform" >
                        <h1>Sign Up</h1>
                        <label for="name">Full Names</label>
                        <input type="text" id ="name" name="Name" placeholder="Full names">
                        <label for="phone">Phone number:</label>
                        <input type="number" id="phone" name="Phone" placeholder="Phone number"
                        >
                        <label for="email"> Email:</label>
                        <input type="email" id="email" name="email" placeholder="Email">
                        <label for="password">Password:</label>
                        <input type="password" id="password_1" name="Passw_1" placeholder="Password">
                        <label for="refferrals">Refferer:</label>
                        <input type="text" id="ref" name="reff" placeholder="Refferer" optional>
                        
                        <label for="terms"><em><strong>By clicking signup you agree to our  <a href="#">Privacy terms and Policy</a> </strong></em></label>
                        <p>Already have an account <a href="login.php">Login</a></p>
                        <button type="submit" name="sign_up"> sign up </button>
                    </form>

                </section>
            </main>

        </div>
    </body>

</html>