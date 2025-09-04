<?php session_start();   ?><head>
<LINK href="estilo.css" rel=stylesheet >
<script> 
function printPage()
{
    //document.getElementById('print').style.visibility = 'hidden';
    // Do print the page
    if (typeof(window.print) != 'undefined') {
        window.print();
    }
    //document.getElementById('print').style.visibility = '';
}

</script> 

</head>


<?php
$dia[1]="Lunes";
$dia[2]="Martes";
$dia[3]="Miercoles";
$dia[4]="Jueves";
$dia[5]="Viernes";
$dia[6]="Sabado";
$dia[7]="Domingo";
include('sqlconect.php');include('fecha.php');

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$sqlalu = "SELECT * FROM cursos Order by coden_c, nrocur_c, letcur_c";
$respr=mysql_db_query($base,$sqlalu); 
echo '<body><table width="65%" border="0" align="left" cellpadding="0" cellspacing="0">';
echo '<tr><td>&nbsp;<td colspan="4"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$nomin;
echo '<tr><td>&nbsp;<td colspan="4"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$dirin;					
echo '<tr><td>&nbsp;<td colspan="4"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$comin;					
echo '<tr><td>&nbsp;<td colspan="4"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">INFORME DE VACANTES ';					
echo '<tr><td>&nbsp;<td>&nbsp;<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> C U R S O';					
echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> MATRICULA';					
echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> MATRICULADOS';					
echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> VACANTES';					

while ($rpr=mysql_fetch_array($respr)) {
		$cur=$rpr["coden_c"]."-".$rpr["nrocur_c"].$rpr["letcur_c"];
		$sqlcu = "SELECT * FROM alumnos WHERE codcur_al='$cur' AND fecret_al='2000/00/00' OR
											  codcur_al='$cur' AND fecret_al='0000/00/00' 
														ORDER BY nrolis_al"; 
		$reste=mysql_db_query($base,$sqlcu);
		$rte=mysql_fetch_array($reste);
		$nal=mysql_num_rows($reste);
   		echo '<tr><td width="10%">&nbsp;<td>&nbsp;<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		echo $rpr["nom_c"];
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		echo $rpr["vaca_c"];
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		echo $nal;
		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
		echo $sdo=$rpr["vaca_c"]- $nal;

}
echo '</table>';

?>


<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
  

}
//-->
</script>