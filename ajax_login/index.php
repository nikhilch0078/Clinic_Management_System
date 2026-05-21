<?php

require("config/connection.php");

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);


    $insert_data = mysqli_query($conn, "INSERT INTO login_form(email, password) VALUES('$email','$password')");
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form method="post">
        <input type="email" name="email" placeholder="email" class="email">
        <span id="error"></span>
        <input type="password" name="password" placeholder="password">
        <input type="submit" name="submit" value="submit">
        <button id="fetchEmail">Get All Emails</button>
        <!-- <ul id="emailList"></ul> -->
    </form>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
$(document).ready(function(){

        $(".email").keyup(function () {
            let value = $('.email').val();
            $.ajax({
                url: "controller.php",
                type: "POST",
                data: {
                    value: value
                },
                success: function (res) {
                    $("#error").text("");
                    if (res === "error") {
                        $("#error").text("error");
                    }


                },
                error: function () {

                }

            });
        });

        $("#fetchEmail").click(function() {
    $.ajax({
        url: "controller.php",
        type: "POST",
        data: {
            action: "fetchData"
        },
        success: function(res) {
            let emails = JSON.parse(res);

            $("#error").text("");
            $("#emailList").empty(); 

            if (emails.length === 0) {
                $("#error").text("No emails found");
            } else {
                emails.forEach(function(email) {
                    $("#emailList").append("<div>" + email + "</div>");
                });
            }
        },
        error: function() {
            $("#error").text("AJAX request failed");
        }
    });
});
});
    </script> 
 
</body>

</html>