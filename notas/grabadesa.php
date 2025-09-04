<?php
include('sqlconect.php');include('fecha.php');

$area1=strtoupper($area1);
$area2=strtoupper($area2);
$area3=strtoupper($area3);
$area4=strtoupper($area4);
$objetivo1=strtoupper($objetivo1);
$objetivo2=strtoupper($objetivo2);
$objetivo3=strtoupper($objetivo3);
$objetivo4=strtoupper($objetivo4);


if (isset($eli)){ 
 	$sql = "DELETE FROM desasoci WHERE cod_ds='$cod'";
	$result = mysql_query($sql);
} else {
	if ($reg=="s" && isset($gra) && $deta!='') {
	 $sql = "INSERT INTO desasoci (cod_ds, deta_ds, area1_ds, objetivo1_ds, campo11_ds, campo12_ds, campo13_ds, campo14_ds, campo15_ds, objetivo11_ds, campo16_ds, campo17_ds, campo18_ds, campo19_ds, campo20_ds,
	 												area2_ds, objetivo2_ds, campo21_ds, campo22_ds, campo23_ds, campo24_ds, campo25_ds, objetivo21_ds, campo26_ds, campo27_ds, campo28_ds, campo29_ds, campo30_ds,
													area3_ds, objetivo3_ds, campo31_ds, campo32_ds, campo33_ds, campo34_ds, campo35_ds, objetivo31_ds, campo36_ds, campo37_ds, campo38_ds, campo39_ds, campo40_ds,
													area4_ds, objetivo4_ds, campo41_ds, campo42_ds, campo43_ds, campo44_ds, campo45_ds, objetivo41_ds, campo46_ds, campo47_ds, campo48_ds, campo49_ds, campo50_ds,
													area5_ds, objetivo5_ds, campo51_ds, campo52_ds, campo53_ds, campo54_ds, campo55_ds, objetivo51_ds, campo56_ds, campo57_ds, campo58_ds, campo59_ds, campo60_ds) ";

	 $sql .= "VALUES ('$cod', '$deta', '$area1', '$objetivo1', '$campo11', '$campo12', '$campo13', '$campo14', '$campo15', '$objetivo11', '$campo16', '$campo17', '$campo18', '$campo19', '$campo20',
	 								   '$area2', '$objetivo2', '$campo21', '$campo22', '$campo23', '$campo24', '$campo25', '$objetivo21', '$campo26', '$campo27', '$campo28', '$campo29', '$campo30',
									   '$area3', '$objetivo3', '$campo31', '$campo32', '$campo33', '$campo34', '$campo35', '$objetivo31', '$campo36', '$campo37', '$campo38', '$campo39', '$campo40',
									   '$area4', '$objetivo4', '$campo41', '$campo42', '$campo43', '$campo44', '$campo45', '$objetivo41', '$campo46', '$campo47', '$campo48', '$campo49', '$campo50',
									   '$area5', '$objetivo5', '$campo51', '$campo52', '$campo53', '$campo54', '$campo55', '$objetivo51', '$campo56', '$campo57', '$campo58', '$campo59', '$campo60')";   
	 $result = mysql_query($sql);

 	} elseif (isset($gra) && $deta!='') {
	 		$sql = "UPDATE desasoci SET deta_ds='$deta', 
						area1_ds='$area1', objetivo1_ds='$objetivo1', campo11_ds='$campo11', campo12_ds='$campo12', campo13_ds='$campo13', campo14_ds='$campo14', campo15_ds='$campo15', objetivo11_ds='$objetivo11', campo16_ds='$campo16', campo17_ds='$campo17', campo18_ds='$campo18', campo19_ds='$campo19', campo20_ds='$campo20',
	 					area2_ds='$area2', objetivo2_ds='$objetivo2', campo21_ds='$campo21', campo22_ds='$campo22', campo23_ds='$campo23', campo24_ds='$campo24', campo25_ds='$campo25', objetivo21_ds='$objetivo21', campo26_ds='$campo26', campo27_ds='$campo27', campo28_ds='$campo28', campo29_ds='$campo29', campo30_ds='$campo30',
	 					area3_ds='$area3', objetivo3_ds='$objetivo3', campo31_ds='$campo31', campo32_ds='$campo32', campo33_ds='$campo33', campo34_ds='$campo34', campo35_ds='$campo35', objetivo31_ds='$objetivo31', campo36_ds='$campo36', campo37_ds='$campo37', campo38_ds='$campo38', campo39_ds='$campo39', campo40_ds='$campo40',
	 					area4_ds='$area4', objetivo4_ds='$objetivo4', campo41_ds='$campo41', campo42_ds='$campo42', campo43_ds='$campo43', campo44_ds='$campo44', campo45_ds='$campo45', objetivo41_ds='$objetivo41', campo46_ds='$campo46', campo47_ds='$campo47', campo48_ds='$campo48', campo49_ds='$campo49', campo50_ds='$campo50',
	 					area5_ds='$area5', objetivo5_ds='$objetivo5', campo51_ds='$campo51', campo52_ds='$campo52', campo53_ds='$campo53', campo54_ds='$campo54', campo55_ds='$campo55', objetivo51_ds='$objetivo51', campo56_ds='$campo56', campo57_ds='$campo57', campo58_ds='$campo58', campo59_ds='$campo59', campo60_ds='$campo60' 

						WHERE cod_ds='$cod'";
			//echo $sql;		
	 	   $result = mysql_query($sql);
	 }
}
 header ("Location: desarrollo.php");
?>
