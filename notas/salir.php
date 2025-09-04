<?php
      session_start();
include('sqlconect.php');
	  
	  $host = $_SERVER["SERVER_NAME"]; 
 	 $fech=time();
 	 $fecr=date("Y").'-'.date("m").'-'.date("d").' '.date("h").':'.date("i").':'.date("s");
 	 $ff=date("Y").'-'.date("m").'-'.date("d");
	 $ip=$_SERVER['REMOTE_ADDR'];
     $sql = "INSERT INTO usutrafo (usu, tipo, nom, ip, fecha, fecreal, crac, fecact) ";
  	 $sql .= "VALUES ('$usu', '$tipon', '$nombre', '$ip', '$fech', '$fecr', '2', '$ff')"; 
   	 $result = mysql_query($sql);
	if (session_is_registered('usu'))   session_destroy();
      //header("Location: index.php");
 
    echo '<script type="text/javascript" language="javascript1.2">';
	echo 'top.location.href = "http://'.$host.'/";';
	echo '</script>';

?>