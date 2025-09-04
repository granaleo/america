<?php
include('sqlconect.php');

if (isset($eli)){ 
 	$sql = "DELETE FROM desacur WHERE codens_dc='$cte' and nrocur_dc='$cnc' AND letcur_dc='$cle' AND coddes_dc='$sel2'";
	$result = mysql_query($sql);
}elseif ($reg==0) {
	 $sql = "INSERT INTO desacur (codens_dc, nrocur_dc, letcur_dc, coddes_dc) ";
	 $sql .= "VALUES ('$cte', '$cnc', '$cle', '$sel2')";
	 $result = mysql_query($sql);
}
 header ("Location: desacurso.php?cte='$cte'&cnc='$cnc'&cle='$cle'");
?>
