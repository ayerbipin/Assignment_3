<?php
$foods = ["Pizza", "Momo", "Burger", "Pasta", "Chowmein"];

echo "My Favorite Foods:<br>";
$number = 1;
foreach ($foods as $food) {
    echo "$number. $food<br>";
    $number++;
}
?>
