<?php
require("about_me.php");
echo"W13_EX02<BR/><HR>";
$link = 
    mysqli_connect("localhost","root","","myschool_C113181180")
    or die("failed to connect to MySQL database!<br/>" );

    echo"Connected database successfilly!<br/>";

    $sql = "SELECT*FROM students";
    echo"SQL query string $sql<br/>";

    if ($result = mysqli_query($link, $sql)) {
        echo"Student data from myschool_C113181180:<br/>";
       

        while ($row = mysqli_fetch_assoc($result)) {
             echo "".$row["sno"]." - ".$row["name"]. "<br/>";
        }
        mysqli_free_result($result);
    }
    mysqli_close($link);