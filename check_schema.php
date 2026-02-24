<?php
include 'db.php';
$res = $conn->query("DESC orders");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
