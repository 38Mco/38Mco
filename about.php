<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>About Us - Cudo Miner</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Roboto:wght@400&display=swap" rel="stylesheet">
    <style>
         .about-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #F7F7F7;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
        }
        .about-container h1 {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            text-align: center;
        }
        .about-container h2 {
            font-family: 'Montserrat', sans-serif;
            color: #2c3e50;
            margin-top: 30px;
        }
        .about-container p, .about-container ul {
            font-family: 'Roboto', sans-serif;
            color: #555;
            line-height: 1.6;
        }
        .about-container ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        .about-container a {
            color: #007bff;
            text-decoration: none;
        }
        .about-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="content.png" alt="Cudo Miner Logo">
            </div>
            <div class="nav-links">
                <a href="profile.php">Dashboard</a>
                <button class="logout-btn"><a href="logout.php">Log Out</a></button>
            </div>
        </nav>
    </header>

    <div class="about-container">
        <h1>About Cudo Miner</h1>

        <h2>Our Mission</h2>
        <p>At <strong>Cudo Miner</strong>, our mission is to democratize cryptocurrency mining, making it accessible, profitable, and sustainable for everyone. Founded in 2017, we aim to simplify the complexities of crypto investments, empowering individuals, gamers, and businesses to unlock their hardware’s potential without needing technical expertise. By leveraging machine-learning-powered software, we optimize your devices to mine the most profitable cryptocurrencies like Bitcoin and Ethereum in real-time, boosting earnings by up to 30%. We’re committed to driving financial empowerment while prioritizing environmental responsibility through carbon-neutral operations and charitable initiatives like Cudo Donate.</p>

        <h2>Our Team</h2>
        <p>Cudo Miner was brought to life by visionary IT experts <strong>Matt Hawkins</strong> and <strong>Duncan Cook</strong>, who founded the company in London, UK. With decades of combined experience in software development and blockchain technology, our leadership team is dedicated to innovation and user-centric solutions. Supported by a global team of engineers, data scientists, and crypto enthusiasts, we’ve built a platform trusted by over 100,000 users worldwide. Our diverse team works tirelessly to enhance our software, ensuring seamless performance across Windows and Linux systems, and to foster a community where anyone can thrive in the crypto economy.</p>

        <h2>Contact Us</h2>
        <p>We’re here to help you start your mining journey or answer any questions about our platform. Reach out to us at:</p>
        <ul>
            <li><strong>Email</strong>: <a href="mailto:">support@cudominer.com</a></li>
            <li><strong>Phone</strong>: </li>
            <li><strong>Address</strong>: Cudo Miner Ltd, 86-90 Paul Street, London, EC2A 4NE, United Kingdom</li>
            <li><strong>Website</strong>: <a href="#" target="_blank">www.cudominer.com</a></li>
            <li><strong>Social Media</strong>: Follow us on <a href="" target="_blank"></a> and <a href="https://www.linkedin.com/company/cudominer" target="_blank">LinkedIn</a> for updates and community events.</li>
        </ul>
        <p>Join the Cudo Miner community today and discover smarter, greener, and more rewarding cryptocurrency mining!</p>
    </div>

    <footer>
        <p>&copy; 2023 cudominer ltd. All rights reserved.</p>
    </footer>
</body>
</html>