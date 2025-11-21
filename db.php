<?php
session_start();

// Initialize variables
$Phonenumber = "";
$Email = "";
$errors = array();

// Database connection
$con = mysqli_connect('localhost', 'root', '', 'test') or die("Connection failed: " . mysqli_connect_error());

// Fetch logged-in user's data if they are logged in
if (isset($_SESSION['Name'])) {
    $phone = $_SESSION['Phone'];

    if (!empty($phone)) {
        // Prepare the query to fetch user data
        $stmt = $con->prepare("SELECT Fnames, Phone, Email, actbalance, refferrals FROM users WHERE Phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Check if user exists
        if (!$user) {
            // Clear session and redirect to login
            session_unset();
            session_destroy();
            header('location: login.php');
            exit();
        }
        $stmt->close();
    } else {
        header('location: login.php');
        exit();
    }
}

// Register a new user
if (isset($_POST['sign_up'])) {
    // Sanitize inputs
    $fnames = mysqli_real_escape_string($con, $_POST['Name']);
    $Phonenumber = mysqli_real_escape_string($con, $_POST['Phone']);
    $Email = mysqli_real_escape_string($con, $_POST['email']);
    $Password_1 = mysqli_real_escape_string($con, $_POST['Passw_1']);

    // Form validation
    if (empty($Phonenumber)) { array_push($errors, "Phone number is required"); }
    if (empty($Email)) { array_push($errors, "Email is required"); }
    if (empty($Password_1)) { array_push($errors, "Password is required"); }
   
    // Check if user already exists 
    $stmt = $con->prepare("SELECT * FROM users WHERE Phone = ? OR Email = ? LIMIT 1");
    $stmt->bind_param("ss", $Phonenumber, $Email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if ($user['Phone'] === $Phonenumber) {
            array_push($errors, "Phone number already exists");
            $_SESSION['errors'] = $errors;
            header('location: signup.php');
            exit();
        }
        if ($user['Email'] === $Email) {
            array_push($errors, "Email already exists");
            $_SESSION['errors'] = $errors;
            header('location: signup.php');
            exit();
        }
    }

    // Register user if no errors
    if (count($errors) == 0) {
        $Password = password_hash($Password_1, PASSWORD_DEFAULT);
        
        $stmt = $con->prepare("INSERT INTO users (Fnames, Phone, Email, Password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fnames, $Phonenumber, $Email, $Password);
        $stmt->execute();

        $_SESSION['Name'] = $fnames;
        $_SESSION['Phone'] = $Phonenumber;
        $_SESSION['success'] = "You are successfully registered";

        if (count($errors) > 0) {
    $_SESSION['errors'] = $errors;
    header('location: profile.php'); 
    exit();
}
        header('location: profile.php');    }
}

// Login a user
if (isset($_POST['log_in'])) {
    // Sanitize inputs
    $Phonenumber = mysqli_real_escape_string($con, $_POST['Phone']);
    $Password = mysqli_real_escape_string($con, $_POST['Passw']);

    // Validation
if (empty($Phonenumber)) {
    array_push($errors, "Phone number is required");
    $_SESSION['errors'] = $errors;
    header('location: login.php');
    exit();
}
if (empty($Password)) {
    array_push($errors, "Please enter your password");
    $_SESSION['errors'] = $errors;
    header('location: login.php');
    exit();
}

    // Check credentials
    if (count($errors) == 0) { 
        $stmt = $con->prepare("SELECT * FROM users WHERE Phone = ?");
        $stmt->bind_param("s", $Phonenumber);
        $stmt->execute();
        $results = $stmt->get_result();
        
        if ($results->num_rows == 1) {
            $user = $results->fetch_assoc();
            if (password_verify($Password, $user['Password'])) {
                $_SESSION['Name'] = $user['Fnames'];
                $_SESSION['Phone'] = $Phonenumber; // Store phone in session
                $_SESSION['success'] = "You are successfully logged in";
                header('location: profile.php');
                exit();
            } else {
                array_push($errors, "Wrong phone number or password");
            }
        } else {
            array_push($errors, "Wrong phone number or password");
        }
    }
}













