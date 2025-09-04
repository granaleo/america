
            <?
$usubd="root";
$pasbd="";
$base="montemar";
$conn = mysql_connect('localhost',$usubd,$pasbd);
mysql_select_db ($base, $conn);

$sSQL="Select * From librosnomina Order By F4, F1";
$result=mysql_db_query($base,$sSQL);
while ($row=mysql_fetch_array($result)){	

	  $cop=$row["F1"];
	  $tit=strtoupper($row["F4"]);
	  $aut=strtoupper($row["F5"]);
	  $edi=strtoupper($row["F6"]);
	  switch ($row["F3"]) {
	  	case "1º":   $cur='110-1A'; break;
	  	case "2º":   $cur='110-2A'; break;
	  	case "3º":   $cur='110-3A'; break;
	  	case "4º":   $cur='110-4A'; break;
	  	case "5º":   $cur='110-5A'; break;
	  	case "6º":   $cur='110-6A'; break;
	  	case "7º":   $cur='110-7A'; break;
	  	case "8º":   $cur='110-8A'; break;
	  	case "Iº":   $cur='310-1A'; break;
	  	case "IIº":  $cur='310-2A'; break;
	  	case "IIIº": $cur='310-3A'; break;
	  	case "IVº":  $cur='310-4A'; break;
	  	default:     $cur=' '; break;
	  
	  }
	  switch (strlen($row["F2"])) {
	  	case 1: $cod='000000'.$row["F2"]; break;
	  	case 2: $cod='00000'.$row["F2"]; break;
	  	case 3: $cod='0000'.$row["F2"]; break;
	  	case 4: $cod='000'.$row["F2"]; break;
	  	case 5: $cod='00'.$row["F2"]; break;
	  	case 6: $cod='0'.$row["F2"]; break;
	  	case 7: $cod=$row["F2"]; break;
	  }
	  echo $cod.'-'.$tit;
	  
    $sql = "INSERT INTO libros (codlib, copia, titlib, autlib, editlib, curso, tipolibro, estado) ";
   	$sql .= "VALUES ('$cod', '$cop', '$tit', '$aut', '$edi', '$cur', '1', '1')";
	$res = mysql_query($sql);

}
?>
