
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    <title>withdraw</title>
</head>
<body>
    <form action="" method="post" style="background-color:#C6E2B5; padding: 20px;">
        <div class="container">
          <main>
                <h1>Withdraw</h1>
                <br>
                <label for="operator">Select An Operator</label>
                <select name="option" id="option">
                    <option value="none">None</option>
                    <option value="652828401">MTN MOMO</option>
                    <option value="687507035">ORANGE OM</option>
                </select><br>
                <br>

                <input type="number" name="Phone" id="Phone" placeholder="Phone number" required>
                <input type="number" name="minvalue" min="5000" placeholder="5000" required>
                <button type="submit" id="withdraw" name="withdraw">Withdraw</button>
           </main>
        </div>

    </form>
</body>
</html>