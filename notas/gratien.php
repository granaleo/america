<?php
include('sqlconect.php');include('fecha.php');
/*print $cat;
print $reg;
print $estipo;
print $restien;
print $fecreste;
print $resciete;
print $fecresci;
print $nrogrdif;
print '('.$cenpad.$perjur.')';
*/

$fecreste=cambia_mysql($fecreste);
$fecresci=cambia_mysql($fecresci);
if ($reg=="s")	{
	 $sql = "INSERT INTO tipoense (cotien, estien, restien, fecreste, resciete, fecresci, centpadr,
	                              persjur, nrogrdif, hinima, hfinma, hinita, hfinta, hinimt, hfinmt,
								  hinive, hfinve ) ";
	 $sql .= "VALUES ('$cat', '$estipo', '$restien', '$fecreste', '$resciete', '$fecresci', '$cenpad',
	                   '$perjur', '$nrogrdif', '$hinima', '$hfinma', '$hinita', '$hfinta', '$hinimt',
					   '$hfinmt', '$hinive', '$hfinve')";
	 $result = mysql_query($sql);
}
else { 
	 $sql = "UPDATE tipoense SET estien='$estipo', restien='$restien', fecreste='$fecreste',
	                            resciete='$resciete', fecresci='$fecresci', centpadr='$cenpad',
	                            persjur='$perjur', nrogrdif='$nrogrdif', hinima='$hinima',
								hfinma='$hfinma', hinita='$hinita', hfinta='$hfinta', 
								hinimt='$hinimt', hfinmt='$hfinmt', hinive='$hinive',
								hfinve='$hfinve'
								WHERE cotien='$cat'";

	 $result = mysql_query($sql);
 }
 header ("Location: tipoen.php?cat=0&col=0");
?>
