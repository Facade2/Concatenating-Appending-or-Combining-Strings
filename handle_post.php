<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<?php
ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

// Script 5.2 - handle_post.php
/* This script receives five values from posting.html:
first_name, last_name, email, posting, submit */

// Get the values from the $_POST array:
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$posting = $_POST['posting'];

//create a full name variable
$name = $first_name . ' ' . $last_name;

//print a message
print "<div>Thank you, $name, for your posting:
<p>$posting</p></div>";


?>	
</body>
</html>