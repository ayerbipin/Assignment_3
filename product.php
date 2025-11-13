<?php
$inventory = [
    ["id" => 101, "name" => "Laptop", "price" => 75000, "stock" => 10],
    ["id" => 102, "name" => "Mouse", "price" => 500, "stock" => 50],
    ["id" => 103, "name" => "Keyboard", "price" => 1200, "stock" => 0],
    ["id" => 104, "name" => "Monitor", "price" => 25000, "stock" => 5]
];

echo "<b>PRODUCT INVENTORY</b><br>";
echo "ID | Name | Price | Stock<br>";
echo "------------------------------<br>";

$totalValue = 0;

foreach ($inventory as $item) {
    echo "{$item['id']} | {$item['name']} | Rs. {$item['price']} | {$item['stock']}<br>";
    $totalValue += $item['price'] * $item['stock'];
}

echo "<br><b>OUT OF STOCK:</b><br>";
foreach ($inventory as $item) {
    if ($item['stock'] == 0) echo "- {$item['name']} (ID: {$item['id']})<br>";
}

echo "<br><b>LOW STOCK (Need Reorder):</b><br>";
foreach ($inventory as $item) {
    if ($item['stock'] > 0 && $item['stock'] < 10)
        echo "- {$item['name']} (ID: {$item['id']}) - Only {$item['stock']} units left<br>";
}

echo "<br>Total Inventory Value: Rs. $totalValue<br>";
?>
