
            <?
$usubd="root";
$pasbd="";
$base="montemar";
$conn = mysql_connect('localhost',$usubd,$pasbd);
mysql_select_db ($base, $conn);

$sSQL="Select * From profe Order By nrut";
$result=mysql_db_query($base,$sSQL);
$codi=211;
while ($row=mysql_fetch_array($result))
{	
	
	  $rus=$row["nrut"].'-'.$row["digv"];
	  echo $rus;
	  $app=$row["app"]; $apm=$row["apm"]; $nom=$row["nom"]; 
	  
	  echo ' - '.$row["app"].' '.$row["apm"].', '.$row["nomb"].'<br>';
	  
    $sql = "INSERT INTO profesor (cod_pr, nom_pr, appat_pr, apmat_pr, rut_pr, tit_pr) ";
   	$sql .= "VALUES ('$codi', '$nom', '$app', '$apm', '$rus', 'TITULADO(A)')";
	$res = mysql_query($sql);
	++$codi;
}
?>
