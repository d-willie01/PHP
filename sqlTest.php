<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new PDO("mysql:host=localhost;dbname=johnwick", "darius", "0000");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->query("SELECT ID, post_title FROM wp_posts LIMIT 5");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['ID'] . " - " . $row['post_title'] . "<br>";
}

?>
