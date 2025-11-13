<?php
$username = "  Ram123  ";
$username = trim($username);

echo "Username: $username<br>";
echo "Length: " . strlen($username) . " characters<br>";

if (strlen($username) >= 5 && strlen($username) <= 15)
    echo "Username is valid (5-15 characters)<br>";
else
    echo "Invalid username length<br>";
?>
