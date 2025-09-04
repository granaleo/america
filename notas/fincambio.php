<?php
      session_start();

include('sqlconect.php');
 
 $sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$rsin = mysql_query($sqlin,$conn); 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin);
$semestre=$rowin["seme1"];
$semestre+=1;
$sqlfi = "UPDATE intitu SET  seme1='$semestre' WHERE unico1='1'";
$resfi = mysql_query($sqlfi);

session_destroy();
$host = $_SERVER["SERVER_NAME"]; 
    echo '<script type="text/javascript" language="javascript1.2">';
	echo 'top.location.href = "http://'.$host.'";';
	echo '</script>';
?>