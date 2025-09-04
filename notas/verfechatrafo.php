<?
 	      include('sqlconect.php');
$scal="Select * From usutrafo Order by corr";
$result=mysql_db_query($base,$scal);
while ($rcur=mysql_fetch_array($result)) {
	$usu=$rcur["usu"];			     	
	echo $usu.' - '.$rcur["fecreal"].'<br>';

	$usucal="Select * From usuarios Where iden='$usu'";
	$resusu=mysql_db_query($base,$usucal);
	$rusu=mysql_fetch_array($resusu);
	$tp=$rusu["tipo"];
	
    $sql = "UPDATE usutrafo SET tipo='$tp'   WHERE usu='$usu'";  
     $res = mysql_query($sql);
	

}
?>
