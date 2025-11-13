<?php
$email = "ayerbipin@gmail.com";

echo "Original: $email<br>";

$cleaned = strtolower(trim($email));
echo "Cleaned: $cleaned<br>";

if (strpos($cleaned, "@") !== false) {
    echo "Valid email format<br>";
    list($username, $domain) = explode("@", $cleaned);
    echo "Username: $username<br>";
    echo "Domain: $domain<br>";
} else {
    echo "Invalid email format<br>";
}
?>
