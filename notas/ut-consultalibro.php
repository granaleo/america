
            <?
$usubd="root";
$pasbd="";
$base="montemar";
$conn = mysql_connect('localhost',$usubd,$pasbd);
mysql_select_db ($base, $conn);

$sSQL="Select * From librosconsulta Order By F1";
$result=mysql_db_query($base,$sSQL);
while ($row=mysql_fetch_array($result)){	
	  $tem=$row["F5"];

		$tSQL="Select * From temalibro Where destem='$tem'";
		$rest=mysql_db_query($base,$tSQL);
		$rt=mysql_fetch_array($rest);
		$ct=$rt["codtem"];
		
	  $cop=$row["F1"];
	  $tit=strtoupper($row["F2"]);
	  $aut=strtoupper($row["F3"]);
	  $edi=strtoupper($row["F4"]);
	  
	  switch (strlen($row["F1"])) {
	  	case 1: $cod='000000'.$row["F1"]; break;
	  	case 2: $cod='00000'.$row["F1"]; break;
	  	case 3: $cod='0000'.$row["F1"]; break;
	  	case 4: $cod='000'.$row["F1"]; break;
	  	case 5: $cod='00'.$row["F1"]; break;
	  	case 6: $cod='0'.$row["F1"]; break;
	  	case 7: $cod=$row["F1"]; break;
	  }
	  echo $cod.'-'.$tit;
	  
    $sql = "INSERT INTO libros (codlib, titlib, autlib, editlib, temlib, tipolibro, estado) ";
   	$sql .= "VALUES ('$cod', '$tit', '$aut', '$edi', '$ct', '2', '1')";
	$res = mysql_query($sql);

}
?>
