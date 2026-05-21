<?php

require('config/connection.php');

// if (isset($_POST['value'])) {

//     $value = $_POST['value'];

//     $sql = "SELECT * FROM login_form WHERE email='$value'";

//     $result = mysqli_query($conn, $sql);

//     if (mysqli_num_rows($result) > 0) {
//         echo "success";
//     } else {
//         echo "error";
//     }
// }




if (isset($_POST['action']) && $_POST['action'] === "fetchData") {

    $sql_query = "SELECT * FROM login_form";
    $result = $conn->query($sql_query);

    if ($result->num_rows > 0) {
        // Collect emails in an array
        $emails = [];
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row['email'];
        }
        // Return as JSON
        echo json_encode($emails);
    } else {
        echo json_encode([]); // empty array if no results
    }

    exit(); // terminate script
}







?>