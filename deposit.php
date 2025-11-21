
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    <title>deposit</title>
</head>
<body>
    <form action="" method="post" style="background-color:#C6E2B5; padding: 20px;">
        <div class="container">
          <main>
                <h1>Deposit</h1>
                <br>
                <label for="operator">Select An Operator</label>
                <select name="option" id="option">
                    <option value="none">None</option>
                    <option value="652828401">MTN MOMO</option>
                    <option value="687507035">ORANGE OM</option>
                </select><br> 
                <br>
                <input type="number" name="Phone" placeholder="Phone number" required>
                <input type="number" name="amount" id="amount" placeholder="Enter Amount" min="5000" required>
                <button type="submit" id="deposit" onclick="window.location.href='tel:'" name="deposit">Deposit</button>
           </main>
        </div>

    </form>
</body>
</html>