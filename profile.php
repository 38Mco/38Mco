<?php include('db.php');

if (!isset($_SESSION['Phone'])) {
    // Not logged in, redirect to login page
    header('Location: login.php');
    exit();
}

// Check if user exists in database
$phone = $_SESSION['Phone'];
$stmt = $con->prepare("SELECT * FROM users WHERE Phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // User not found, redirect to login page
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style1.css">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
        <title>profile</title>
    </head>

    
    <body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="content.png" alt="Cudo Miner Logo">
            </div>
            <div class="nav-links">
                <a href="about.php">About Us</a>
                <button class="logout-btn"><a href="logout.php">Log Out</a></button>
            </div>
        </nav>
    </header>

        <div class="container">
        <main>
        <div class = "user_profile" style="background-color:#C6E2B5; padding: 20px;">
          <h1>Dashboard</h1>

          <div id="userInfo">
            <p>User Name: <span id= 'name'>Loading...</span> </p>
            <p>Balance:  <span id= "balance">Loading...</span> XAF</p>
            <p>Refferals: <span id = "ref">Loading...</span> </p>
            <p><a href="#">click here</a> to invite friends and get 10% bonus from their deposits</p>            
            </div>

            <div id="buttons">
            <button ><a href="deposit.php">DEPOSIT</a></button>
            <button><a href="withdraw.php">WITHDRAW</a></button>
            <button><a href="history.php">HISTORY</a></button>
            </div>
        </div>
        </main>
        </div>


        <form action="profile.php" method="post">
         <div class="container">
         <main>
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
             <h1>MINER 01</h1>
            <img src="machine01.jpg" alt="loading..." width="150px" height="150px"><br>
         <p>Cloud 1 Baikal N+</p>
          <p>Procedue Per Day : 0.005%</p>
          <p>Hired Units:<span id="count_M1"></span></p>
          <p>Unit Price : 2500 XAF </p>
          <button class="buy-btn" name = "miner01" data-machine="miner01" data-price = "2500">Buy</button>
          <div id="purchaseResult_miner01"></div>
             </div>
           </main>
          </div>
        </form>

        <form action="profile.php" method="post">
          <div class="container">
         <main>     
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
          <h1>MINER 02</h1>
          <img src="machine02.jpg" alt="loading..." width="150px" height="150px">
          <p>Cloud 2 Bitmain Antminer S7</p>
          <p>Procedue Per Day : 0.5%</p>
          <p>Hired Units: <span id="count_M2"></span></p>
          <p>Unit Price : 5000 XAF </p>
          <button class="buy-btn" name = "miner02" data-price = "5000" data-machine="miner02">Buy</button>
          <div id="purchaseResult_miner02"></div>
        </div>
        </main>
        </div>
        </form>

        <form action="profile.php" method="post">
          <div class="container">
            <main>     
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
          <h1>MINER 03</h1>
          <img src="machine03.jpg" alt="loading..." width="150px" height="150px">
          <p>Cloud 3 Pagolin Miner M3X</p>
          <p>Procedue Per Day : 0.5%</p>
          <p>Hired Units: <span id="count_M3"></span></p>
          <p>Unit Price : 10000 XAF </p>
          <button class="buy-btn" name="miner03" data-price = "10000" data-machine="miner03">Buy</button>
          <div id="purchaseResult_miner03"></div>
        </div>
        </main>
        </div>
        </form>

        <form action="profile.php" method="post">
           <div class="container">
        <main> 
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
          <h1>MINER 04</h1>
          <img src="machine04.jpg" alt="loading..." width="150px" height="150px">
          <p>Cloud 4 Baikal N++</p>
          <p>Procedue Per Day : 0.5%</p>
          <p>Hired Units: <span id="count_M4"></span></p>
          <p>Unit Price : 15000 XAF </p>
          <button class="buy-btn" name = "miner04" data-price = "15000" data-machine="miner04">Buy</button>
          <div id="purchaseResult_miner04"></div>
        </div>
        </main>
        </div>
        </form>

        <form action="profile.php" method="post">
           <div class="container">
        <main>      
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
          <h1>MINER 05</h1>
          <img src="machine05.jpg" alt="loading..." width="150px" height="150px">
          <p>Cloud 4 Alvon 741</p>
          <p>Procedue Per Day : 0.5%</p>
          <p>Hired Units:<span id="count_M5"></span></p>
          <p>Unit Price : 20000 XAF </p>
          <button class="buy-btn" name = "miner05" data-price = "20000" data-machine="miner05">Buy</button>
          <div id="purchaseResult_miner05"></div>
        </div>
        </main>
        </div>
        </form>

        <form action="profile.php" method="post">
          <div class="container">
        <main>   
        <div class = "user_profile" style="background-color:#F7F7F7; padding: 20px; margin-top:10px">
          <h1>MINER 06</h1>
          <img src="machine06.jpg" alt="loading..." width="150px" height="150px">
          <p>Cloud 5 Bitman Antminer TRX</p>
          <p>Procedue Per Day : 0.5%</p>
          <p>Hired Units:<span id="count_M6"></span></p>
          <p>Unit Price : 25000 XAF </p>
          <button class="buy-btn" name = "miner06" data-price = "25000" data-machine="miner06">Buy</button>
          <div id="purchaseResult_miner06"></div>
        </div>
        </main>
        </div>
        </form>

        <footer>
          <p>&copy; 2023 cudominer ltd. All rights reserved.</p>
        </footer>
    <script>
      function loaduserdata(){
        fetch('user.php')
        .then(res => res.json())
        .then(data => {
          document.getElementById('balance').textContent = data.balance;
          document.getElementById('name').textContent = data.name;
          document.getElementById('ref').textContent = data.ref;
          document.getElementById('count_M1').textContent = data.count_M1;
          document.getElementById('count_M2').textContent = data.count_M2;
          document.getElementById('count_M3').textContent = data.count_M3;
          document.getElementById('count_M4').textContent = data.count_M4;
          document.getElementById('count_M5').textContent = data.count_M5;
          document.getElementById('count_M6').textContent = data.count_M6

        });
      }

      loaduserdata();
    </script>
    <script src="script.js"></script>
    </body>

</html>