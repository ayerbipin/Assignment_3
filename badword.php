<?php
$comment = "This is a damn good product but the service is hell";
$badWords = ["damn", "hell"];

$censored = $comment;
$count = 0;

foreach ($badWords as $word) {
    if (stripos($censored, $word) !== false) {
        $censored = str_ireplace($word, "****", $censored);
        $count++;
    }
}

echo "Original: $comment<br>";
echo "Censored: $censored<br>";
echo "Words censored: $count<br>";
?>
