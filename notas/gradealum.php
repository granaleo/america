<?php 
session_start();

include('sqlconect.php');


$c111=strtoupper($c111);
$c211=strtoupper($c211);
$c121=strtoupper($c121);
$c221=strtoupper($c221);
$c131=strtoupper($c131);
$c231=strtoupper($c231);

$c112=strtoupper($c112);
$c212=strtoupper($c212);
$c122=strtoupper($c122);
$c222=strtoupper($c222);
$c132=strtoupper($c132);
$c232=strtoupper($c232);

$c113=strtoupper($c113);
$c213=strtoupper($c213);
$c123=strtoupper($c123);
$c223=strtoupper($c223);
$c133=strtoupper($c133);
$c233=strtoupper($c233);

$c114=strtoupper($c114);
$c214=strtoupper($c214);
$c124=strtoupper($c124);
$c224=strtoupper($c224);
$c134=strtoupper($c134);
$c234=strtoupper($c234);

$c115=strtoupper($c115);
$c215=strtoupper($c215);
$c125=strtoupper($c125);
$c225=strtoupper($c225);
$c135=strtoupper($c135);
$c235=strtoupper($c235);

$c116=strtoupper($c116);
$c216=strtoupper($c216);
$c126=strtoupper($c126);
$c226=strtoupper($c226);
$c136=strtoupper($c136);
$c236=strtoupper($c236);



if ($reg=="N"){
    $sql = "INSERT INTO desalum (codalu_da, semes_da, campo11_da, campo12_da, campo13_da, campo14_da, campo15_da, campo16_da,
											     	  campo21_da, campo22_da, campo23_da, campo24_da, campo25_da, campo26_da) ";
	switch ($semestre) {
	case 1:	$sql .= " VALUES ('$alu', '$semestre', '$c111', '$c112', '$c113', '$c114', '$c115', '$c116',
										   '$c211', '$c212', '$c213', '$c214', '$c215', '$c216')"; break;
	case 2:	$sql .= " VALUES ('$alu', '$semestre', '$c121', '$c122', '$c123', '$c124', '$c125', '$c126',
										   '$c221', '$c222', '$c223', '$c224', '$c225', '$c226')"; break;
	case 3:	$sql .= " VALUES ('$alu', '$semestre', '$c131', '$c132', '$c133', '$c134', '$c135', '$c136',
										   '$c231', '$c232', '$c233', '$c234', '$c235', '$c236')"; break;
	}										   
    $result = mysql_query($sql);
} else {
	$sql = "UPDATE desalum SET ";
	switch ($semestre) {
	case 1:	$sql .= "campo11_da='$c111', campo12_da='$c112', campo13_da='$c113', campo14_da='$c114', campo15_da='$c115',
					 campo16_da='$c116',
					 campo21_da='$c211', campo22_da='$c212', campo23_da='$c213', campo24_da='$c214', campo25_da='$c215',
					 campo26_da='$c216'";  break;
	case 2:	$sql .= "campo11_da='$c121', campo12_da='$c122', campo13_da='$c123', campo14_da='$c124', campo15_da='$c125',
					 campo16_da='$c126',
					 campo21_da='$c221', campo22_da='$c222', campo23_da='$c223', campo24_da='$c224', campo25_da='$c225',
					 campo26_da='$c226'";  break;
	case 3:	$sql .= "campo11_da='$c131', campo12_da='$c132', campo13_da='$c133', campo14_da='$c134', campo15_da='$c135',
					 campo16_da='$c136',
					 campo21_da='$c231', campo22_da='$c232', campo23_da='$c233', campo24_da='$c234', campo25_da='$c235',
					 campo26_da='$c236'";  break;
	}										   
	$sql .= " WHERE codalu_da='$alu' AND semes_da='$semestre'";
	$result = mysql_query($sql);
}

 header ("Location: desalumno.php?prf=$prf&cte=$cte&cnc=$cnc&cle=$cle");
?>
