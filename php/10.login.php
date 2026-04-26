<?php
   $conn=mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
   $result=mysqli_query($conn, "select * from user");
   $login=FALSE;
   while ($row=mysqli_fetch_array($result)) {
     if (($_POST["id"]==$row["id"]) && ($_POST["pwd"]==$row["pwd"])) {
       $login=TRUE;
     }
   } 
   if ($login==TRUE) {
    session_start();
    $_SESSION["id"]=$_POST["id"];
    echo "registration successful";
    echo "<meta http-equiv=REFRESH content='3, url=11.bulletin.php'>";
   }
  else{
    echo "username/password incorrect";
    echo "<meta http-equiv=REFRESH content='3, url=2.login.html'>";
  }
?>