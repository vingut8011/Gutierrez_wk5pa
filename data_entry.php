<?php
session_start();

// If form submitted
if (isset($_POST['name']) && isset($_POST['dob'])) {

    $name = $_POST['name'];
    $dob = $_POST['dob'];

    // Store name in COOKIE
    setcookie("user_name", $name, time() + 3600, "/");

    // Store date of birth in SESSION
    $_SESSION['dob'] = $dob;
}

// Get stored values
$stored_name = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "";
$stored_dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "";
?>

<html>
<head>
<title>Vincent Gutierrez Wk 5 Performance Assessment</title>
</head>

<body>

<h2>Store your name in a cookie and birthdate in the session</h2>

<form method="POST">

Name:
<input type="text" name="name" value="<?php echo $stored_name; ?>">
<br><br>

Date of Birth:
<input type="date" name="dob" value="<?php echo $stored_dob; ?>">
<br><br>

<input type="submit" value="Submit">

</form>

<br>

<a href="data_display.php">Show Data Display Page</a>

</body>
</html>