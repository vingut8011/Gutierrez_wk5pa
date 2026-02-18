<?php
session_start();

// Read cookie
$name = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "No name stored";

// Read session
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "No DOB stored";
?>

<html>
<head>
    <title>Vincent Gutierrez Wk 5 Performance Assessment</title>
</head>

<body>

<h2>The Name in the Cookie is: <?php echo $name; ?></h2>

<h2>The Birthdate in the Session is: <?php echo $dob; ?></h2>

<br>

<a href="data_entry.php">Back to Data Entry Page</a>

</body>
</html>