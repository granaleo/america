<?php session_start(); 
if (!session_is_registered('usu') || $passwd!=$pas) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 


if ($blo==0) $blq=1; else $blq=0;		   
include('sqlconect.php');
$sqlu="Select * From usuarios Order By nomb";
$resusu=mysql_db_query($base,$sqlu);
while ($rusu=mysql_fetch_array($resusu)) {
 if ($rusu["tipo"]!=1) {
 	 $cod=$rusu["iden"];
	 $nasql = "UPDATE usuarios SET bloqueo='$blq' WHERE iden='$cod'";
	 $result = mysql_query($nasql);
 }
}
echo'<table width="80%" border="0" align="center">
  <tr>
    <td><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">Proceso realizado satisfactoriamente</font></td>
  </tr>
</table>
';
?>