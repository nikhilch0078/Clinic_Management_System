<?php

require('config/connection.php');


$query = "SELECT * FROM login_form";
$result = mysqli_query($conn, $query);

$data = array();
while($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($names);

?>


?>