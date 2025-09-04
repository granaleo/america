<?php
include('sqlconect.php');
/*print $cat; print $col; 
print $sele1;
print $sele2;
print $desc_nivel;
print $cod_pr;
print $plapro;
print $deceva;
$nom_c=$nom_c.'"'.$sele2.'"'.' ('.$desc_nivel.')';
print $nom_c; 
print $reg; 
*/
$nom_c=$nom_c.' "'.$sele2.'"'.' ('.$desc_nivel.')';
if ($eli==2) {
	$sql = "DELETE FROM cursos WHERE coden_c='$cat' AND nrocur_c='$sele1' AND letcur_c='$sele2'";
	$result = mysql_query($sql);
} else {
      if ($reg=="s")	{
		$sql = "INSERT INTO cursos (coden_c, nrocur_c, letcur_c, nom_c, deceva_c, decpla_c, prjecu_c, emite_c, vaca_c, sececo_c, trab1_c, trab2_c, trab3_c) ";
		$sql .= "VALUES ('$cat', '$sele1', '$sele2', '$nom_c', '$deceva', '$plapro', '$cod_pr', '$emite_c', '$vaca_c', '$sececo', '$trab1_c', '$trab2_c', '$trab3_c')";
		 $result = mysql_query($sql);
	} else {
	 $sql = "UPDATE cursos SET  nom_c='$nom_c', deceva_c='$deceva', decpla_c='$plapro', prjecu_c='$cod_pr', emite_c='$emite_c', vaca_c='$vaca_c', sececo_c='$sececo', trab1_c='$trab1_c', trab2_c='$trab2_c', trab3_c='$trab3_c'								
								WHERE coden_c='$cat' AND nrocur_c='$sele1' AND letcur_c='$sele2'";

	 $result = mysql_query($sql);
	}
}
 header ("Location: cursos.php?cat='.$cat.'&col=$col");
?>
