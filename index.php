<?php
$db_user = "root";
$db_pass = "rootroot";
$db_hostname = "localhost";
$db = "josh_test";

$mysqli = new mysqli($db_hostname, $db_user, $db_pass, $db);

if ($mysqli->connect_error) {
    die("A grave error has occurred: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM dummy_data";
$res = $mysqli->query($sql);

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_array()) {
        echo "<h2>" . $row["title"] . " by " . $row["author"] . "</h2>";
    }
} else {
    echo "No records found.";
}
