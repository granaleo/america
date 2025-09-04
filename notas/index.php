<?php
include('sqlconect.php');

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tit=$row["nomb1"].' - '.$row["cdad1"];
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">
<html>
<head>
<title><?php echo $tit ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="shortcut icon" href="images/ico.ico"> 

<LINK href="estilo.css" rel=stylesheet>

</head>

<frameset rows="100%,*" cols="*" framespacing="0" frameborder="NO" border="0" onLoad="window.status='<?php echo $tit ?> '">
  <frame src="login.php" name="mainprin">
<frame src="UntitledFrame-1"></frameset><noframes></noframes>
</html>
