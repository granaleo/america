<?php
	echo '<FORM METHOD="POST" ACTION="ingnprofe.php" NAME="numeronota">';
	$sqlpru="Select * From prueba WHERE codprop='$profe' AND prusint>0 ORDER BY codcurp, nrosubs, codsubsp";
	$respru=mysql_db_query($base,$sqlpru);
	echo '<input type="hidden" name="cris" value='.$cris.'>';
	echo '<input type="hidden" name="prs" value='.$prs.'>';

	echo '<select name="codi">';
	while ($row=mysql_fetch_array($respru))
	{
	    $a=0;
		$q=$w=" ";
		do {
		   $q=substr($row["codcurp"],$a,1);
		   if ($q!="-"){
		      $w.=$q;
		      ++$a;
		   }
		} while ($q!="-");
		$tipoe=$w; $gion=substr($row["codcurp"],$a,1); ++$a;$nmb=substr($row["codcurp"],$a,1); ++$a;
		$ltr=substr($row["codcurp"],$a,1);
		$sqlasi="Select * From cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'";
		$resasi=mysql_db_query($base,$sqlasi);
		$rowasi=mysql_fetch_array($resasi);
	   	$nmc=$rowasi["nom_c"];
	
	   $codpro=$row['codprop'];
	   $coda=$row['codsubsp'];
	   $sqlasi="Select * From subsectores WHERE codsubs='$coda'";
	   $resasi=mysql_db_query($base,$sqlasi);
	   $rowasi=mysql_fetch_array($resasi);
	   $nomasi=$rowasi["nomsubs"];
	   echo '<option value='.$row["codcurp"].'.'.$row["codsubsp"].'.'.'>'.$nmc.' ->  '.substr($nomasi,0,35);
	}
	echo '</select><br>&nbsp;<br>';
	echo '<input name="SUBMIT" type="submit" class="marquesina" value="Editar Prueba de Sintesis"> ';
?>