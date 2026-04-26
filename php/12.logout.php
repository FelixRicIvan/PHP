<?php
    session_start();
    unset($_SESSION["id"]);
    echo "Registration Successful....";
    echo "<meta http-equiv=REFRESH content='3; url=2.login.html'>";
?>