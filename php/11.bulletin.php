<?php
    error_reporting(0);
    session_start();
    if (!$_SESSION["id"]) {
        echo "Register required!";
        echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";
    }
    else{
        echo "Welcome, ".$_SESSION["id"]."[<a href=12.logout.php>Register</a>] [<a href=18.user.php>Manage User</a>] [<a href=22.bulletin_add_form.php>New Announcement</a>]<br>";
        $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
        $result=mysqli_query($conn, "select * from bulletin");
        echo "<table border=2><tr><td></td><td>Announcement Number</td><td>Category</td><td>Title</td><td>Contents</td><td>Posting Time</td></tr>";
        while ($row=mysqli_fetch_array($result)){
            echo "<tr><td><a href=26.bulletin_edit_form.php?bid={$row["bid"]}>Edit</a> 
            <a href=28.bulletin_delete.php?bid={$row["bid"]}>Delete</a></td><td>";
            echo $row["bid"];
            echo "</td><td>";
            echo $row["type"];
            echo "</td><td>"; 
            echo $row["title"];
            echo "</td><td>";
            echo $row["content"]; 
            echo "</td><td>";
            echo $row["time"];
            echo "</td></tr>";
        }
        echo "</table>";
    }
?>