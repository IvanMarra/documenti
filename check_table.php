<?php
// Script to check table structure
$db = mysqli_connect('localhost', 'root', '', 'new_documenti');
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
$result = mysqli_query($db, "DESCRIBE articles");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Error: " . mysqli_error($db);
}
mysqli_close($db);
