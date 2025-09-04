
            <?
$usubd="root";
$pasbd="";
$base="montemar";
$conn = mysql_connect('localhost',$usubd,$pasbd);
mysql_select_db ($base, $conn);

$sSQL="Select * From librosvideos Order By F1";
$result=mysql_db_query($base,$sSQL);
$nro=30000;
while ($row=mysql_fetch_array($result)){	
		
	  $col=$row["F1"];
	  $des=$row["F5"];
	  $tit=strtoupper($row["F3"]);
	  
	  switch (strlen($nro)) {
	  	case 1: $cod='000000'.$nro; break;
	  	case 2: $cod='00000'.$nro; break;
	  	case 3: $cod='0000'.$nro; break;
	  	case 4: $cod='000'.$nro; break;
	  	case 5: $cod='00'.$nro; break;
	  	case 6: $cod='0'.$nro; break;
	  	case 7: $cod=$nro; break;
	  }
	  echo $cod.'-'.$tit;
	  
    $sql = "INSERT INTO libros (codlib, titlib, tipolibro, estado, deslib, codold) ";
   	$sql .= "VALUES ('$cod', '$tit', '5', '1', '$des', '$col')";
	$res = mysql_query($sql);
	++$nro;

}
?>
