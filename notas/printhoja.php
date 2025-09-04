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
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
</STYLE>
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
     $a=0;
     $q=$w=" ";
     do {
        $q=substr($sel1,$a,1);
        if ($q!="-"){
           $w.=$q;
           ++$a;
           }
        } while ($q!="-");
        $codte=trim($w); ++$a;
        $codgr=trim(substr($sel1,$a,1));++$a;
        $codle=trim(substr($sel1,$a,1));
		
$sqlcurso = "SELECT * FROM cursos WHERE coden_c='$codte' AND nrocur_c='$codgr' and letcur_c='$codle'"; 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);





if ($orden==1)  $sqlalu = "SELECT * FROM alumnos where codcur_al='$sel1' Order by nrolis_al"; 
else   $sqlalu = "SELECT * FROM alumnos where codcur_al='$sele' Order by apell_al, apmat_al, nomb_al"; 

		$vp=1;$lin=1; $sap='';
       	$respr=mysql_db_query($base,$sqlalu); 
		while ($rpr=mysql_fetch_array($respr)) {
			$fr=$rpr["fecret_al"];
			if (substr($fr,5,2)==0) { 
    			echo '<table width="95%" border="0" align="center" cellpadding="0" cellspacing="0">';
				echo '<tr><td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;'.$nomin;
				echo '<tr><td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;'.$dirin;					
				echo '<tr><td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;'.$comin.'<br>';					
				echo '<tr><td colspan="2"><div align="center"><font size="3" face="Geneva, Arial, Helvetica, sans-serif"><strong>HOJA DE VIDA (2005)</strong><br>&nbsp;<br>';					
			
				echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; Nro. lista : '.$rpr["nrolis_al"];					
				echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; Curso : '.$rowcurso["nom_c"];					
				echo '<tr><td colspan="2"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; Alumno : '.$rpr["nomb_al"].', '.$rpr["apell_al"].' '.$rpr["apmat_al"];					
				echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; Apoderado Titular : '.$rpr["nomapo_al"];					
				echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; Apoderado Suplente : '.$rpr["nomdep_al"];					
				echo '</table><br>';
    			echo '<table width="94%" border="1" align="center" cellpadding="0" cellspacing="0">';
				echo '<tr><td width="20%"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> FECHA ';
				echo '<td><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> DESCRIPCION ';
				echo '<td width="20%"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> FIRMA ';
				for ($i=1; $i<30;$i++) {
					echo '<tr><td height="26"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; ';
					echo '<td height="26"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
					echo '<td height="26"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;';
				}
				echo '</table>';
				echo '<H1 class=SaltoDePagina> </H1>';
			}

		}

?>


<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
  

}
//-->
</script>