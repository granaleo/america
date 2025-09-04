<?
include('sqlconect.php');include('fecha.php');
$fec=date("Y").'-'.date("m").'-'.date("d");
$hor=date("H").':'.date("i").':'.date("s");

$sqlnv="Select * From notivis  Where corrnot='$noti' AND usuario='$usuario'";
$resnv=mysql_db_query($base,$sqlnv);
$rnv=mysql_fetch_array($resnv);
$corr=$rnv["corr"];

if ($rnv) {
		 $sql = "UPDATE notivis SET more='$more'	WHERE corr='$corr'";
		 $result = mysql_query($sql);

} else {
	     $sql = "INSERT INTO notivis (corrnot, usuario, tipo, fecha, hora, more) ";
  		 $sql .= "VALUES ('$noti', '$usuario', '$tipo', '$fec', '$hor', '$more')"; 
	   	 $result = mysql_query($sql);	
	}

echo $usuario.'-'.$noti.'-'.$more.'-'.$tipo;
echo'<script language="JavaScript" type="text/JavaScript">
window.close()
</script>
';

?>