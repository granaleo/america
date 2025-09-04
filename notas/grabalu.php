<?php
include('sqlconect.php');include('fecha.php');
$iden_al=strtoupper($iden_al);
$apell_al=strtoupper($apell_al);
$apmat_al=strtoupper($apmat_al);
$rut_al=strtoupper($rut_al);
$nomb_al=strtoupper($nomb_al);
$sexo_al=strtoupper($sexo_al);
$origen_al=strtoupper($origen_al);
$dire_al=strtoupper($dire_al);
$com_al=strtoupper($com_al);
$fono_al=strtoupper($fono_al);
$sector_al=strtoupper($sector_al);
$diraca_al=strtoupper($diraca_al);
$comaca_al=strtoupper($comaca_al);
$fonaca_al=strtoupper($fonaca_al);
$secaca_al=strtoupper($secaca_al);
$rutpad_al=strtoupper($rutpad_al);
$nompad_al=strtoupper($nompad_al);
$ocupad_al=strtoupper($ocupad_al);
$prepad_al=strtoupper($prepad_al);
$escpad_al=strtoupper($escpad_al);
$rutmad_al=strtoupper($rutmad_al);
$nommad_al=strtoupper($nommad_al);
$ocumad_al=strtoupper($ocumad_al);
$premad_al=strtoupper($premad_al);
$escmad_al=strtoupper($escmad_al);
$rutapo_al=strtoupper($rutapo_al);
$nomapo_al=strtoupper($nomapo_al);
$ocuapo_al=strtoupper($ocuapo_al);
$parapo_al=strtoupper($parapo_al);
$mailapo_al=strtoupper($mailapo_al);
$rutdep_al=strtoupper($rutdep_al);
$nomdep_al=strtoupper($nomdep_al);
$ocudep_al=strtoupper($ocudep_al);
$pardep_al=strtoupper($pardep_al);
$maildep_al=strtoupper($maildep_al);

$cas2_al=strtoupper($cas2_al);
$beca1_al=strtoupper($beca1_al);
$beca2_al=strtoupper($beca2_al);
$origindi_al=strtoupper($origindi_al);
$becajuna_al=strtoupper($becajuna_al);
$chisoli_al=strtoupper($chisoli_al);
$alurepite_al=strtoupper($alurepite_al);
$aluemba_al=strtoupper($aluemba_al);
$fecnac_al=cambia_mysql($fecnac_al);
$fecing_al=cambia_mysql($fecing_al);
$fecret_al=cambia_mysql($fecret_al);

/*
print $origindi_al;
print $becajuna_al;
print $chisoli_al;
print $alurepite_al;
print $aluemba_al;
*/

	if (isset($eli)){ 
 	$sql = "DELETE FROM alumnos WHERE iden_al='$iden_al'";
	$result = mysql_query($sql);
	}
	else {
	if ($reg=="s" && isset($gra))
	{
	 $sqlna = "SELECT * FROM nroalumno WHERE cod_na=1"; 
     $rna = mysql_query($sqlna,$conn); 
     $resna=mysql_db_query($base,$sqlna);
     $rowna=mysql_fetch_array($resna);
     $nrocorr=++$rowna["correl_na"]; $iden_al=$nrocorr;
	 $ssql = "SELECT * FROM alumnos WHERE iden_al='$iden_al'"; 
	 $rs = mysql_query($ssql,$conn); 
	 $sql = "INSERT INTO alumnos (iden_al, apell_al, apmat_al, rut_al, extran_al, nomb_al, sexo_al, matr_al, origen_al, fecnac_al, codcur_al, dire_al,
	                              com_al, fono_al, sector_al, diraca_al, comaca_al, fonaca_al, secaca_al, rutpad_al, nompad_al,
								  ocupad_al, prepad_al, escpad_al, rutmad_al, nommad_al, ocumad_al, premad_al, escmad_al, rutapo_al,
								  nomapo_al, ocuapo_al, parapo_al, mailapo_al, rutdep_al, nomdep_al, ocudep_al, pardep_al, maildep_al, ingdep_al, cas2_al, beca1_al, beca2_al, 
								  origindi_al, becajuna_al, chisoli_al, alurepite_al, aluemba_al, fecing_al, fecret_al, mailalu) ";
	 $sql .= "VALUES ('$iden_al', '$apell_al', '$apmat_al', '$rut_al', '$campo', '$nomb_al', '$sexo_al', '$matr_al', '$origen_al', '$fecnac_al', '$nrocur', '$dire_al',
	                   '$com_al', '$fono_al', '$sector_al', '$diraca_al', '$comaca_al', '$fonaca_al', '$secaca_al', '$rutpad_al', '$nompad_al', 
					   '$ocupad_al', '$prepad_al', '$escpad_al', '$rutmad_al', '$nommad_al', '$ocumad_al', '$premad_al', '$escmad_al', '$rutapo_al',
					   '$nomapo_al', '$ocuapo_al', '$parapo_al', '$mailapo_al', '$rutdep_al', '$nomdep_al', '$ocudep_al', '$pardep_al', '$maildep_al',  '$ingdep_al', '$cas2_al', '$beca1_al', '$beca2_al',
					   '$origindi_al', '$becajuna_al', '$chisoli_al', '$alurepite_al', '$aluemba_al', '$fecing_al', '$fecret_al', '$mailalu')";
	 $result = mysql_query($sql);
	 $nasql = "UPDATE nroalumno SET correl_na='$iden_al' WHERE cod_na=1";
	 $result = mysql_query($nasql);

 	}
	elseif (isset($gra)) {
	 $ssql = "SELECT * FROM alumnos WHERE iden_al='$iden_al'"; 
	 $rs = mysql_query($ssql,$conn); 
	 $sql = "UPDATE alumnos SET apell_al='$apell_al', apmat_al='$apmat_al', rut_al='$rut_al', extran_al='$campo', nomb_al='$nomb_al',
	                            sexo_al='$sexo_al', matr_al='$matr_al', origen_al='$origen_al', fecnac_al='$fecnac_al', codcur_al='$nrocur',
								dire_al='$dire_al', com_al='$com_al', fono_al='$fono_al', sector_al='$sector_al', diraca_al='$diraca_al', comaca_al='$comaca_al', fonaca_al='$fonaca_al', secaca_al='$secaca_al',
								rutpad_al='$rutpad_al', nompad_al='$nompad_al', ocupad_al='$ocupad_al', prepad_al='$prepad_al', escpad_al='$escpad_al', rutmad_al='$rutmad_al', nommad_al='$nommad_al',
								ocumad_al='$ocumad_al', premad_al='$premad_al', escmad_al='$escmad_al', rutapo_al='$rutapo_al',
								nomapo_al='$nomapo_al', ocuapo_al='$ocuapo_al', parapo_al='$parapo_al', mailapo_al='$mailapo_al', rutdep_al='$rutdep_al', nomdep_al='$nomdep_al', ocudep_al='$ocudep_al', pardep_al='$pardep_al', maildep_al='$maildep_al', ingdep_al='$ingdep_al', cas2_al='$cas2_al', 
								beca1_al='$beca1_al', beca2_al='$beca2_al', origindi_al='$origindi_al', becajuna_al='$becajuna_al', chisoli_al='$chisoli_al', 
								alurepite_al='$alurepite_al', aluemba_al='$aluemba_al', fecing_al='$fecing_al', fecret_al='$fecret_al', mailalu='$mailalu'
								WHERE iden_al='$iden_al'";

	 $result = mysql_query($sql);
	 $nm=$apell_al.' '.$apmat_al.', '.$nomb_al;
	 $sql = "UPDATE libro SET nomalul='$nm' WHERE codalul='$iden_al'";
	 $result = mysql_query($sql);
	 }
	}
 header ("Location: alumno.php?cris=".$cris);
?>
