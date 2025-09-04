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
switch ($opcion) {
  case '1' : $sqlalu = "SELECT * FROM alumnos Order by rutapo_al, codcur_al"; $tit="el Apoderado"; break;
  case '2' : $sqlalu = "SELECT * FROM alumnos Order by rutpad_al, codcur_al"; $tit="el Padre";  break;
  case '3' : $sqlalu = "SELECT * FROM alumnos Order by rutmad_al, codcur_al"; $tit="la Madre";  break;
  case '4' : $sqlalu = "SELECT * FROM alumnos Order by rutdep_al, codcur_al"; $tit="el Dependiente Económico";  break;
}            
		$vp=1;$lin=1; $sap='';
       	$respr=mysql_db_query($base,$sqlalu); 
		while ($rpr=mysql_fetch_array($respr)) {
			$fr=$rpr["fecret_al"];
			if (substr($fr,5,2)==0) { 
				if ($lin==1) {
    				echo '<table width="98%" border="0" align="center" cellpadding="0" cellspacing="0">';
					echo '<tr><td colspan="8"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$nomin;
					echo '<tr><td colspan="8"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$dirin;					
					echo '<tr><td colspan="8"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$comin.'<br>';					
					echo '<tr><td colspan="8"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Informe de familias (Agrupado por '.$tit.')<br>&nbsp;<br>';					
			
					echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> Corr';					
					echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> Agrupado por '.$tit;					
					echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> Nombre del Alumno';					
					echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> Curso';					
				}
				++$lin;
				$uno=$rpr["codcur_al"];
				$a=0;
			    $q=$w=" ";
			    do {
			        $q=substr($uno,$a,1);
			        if ($q!="-"){
			           $w.=$q;
			           ++$a;
			         }
			    } while ($q!="-");
			    $cte=$w;
			    $q=$w=" ";
			    ++$a;
			    $cgr=substr($uno,$a,1);++$a;
			    $cle=substr($uno,$a,1);
				$cgr=trim($cgr); 
				$cle=trim($cle); 
 	 			$sqlcur="SELECT * FROM cursos WHERE coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
				$rescur=mysql_db_query($base,$sqlcur);
				$rcur=mysql_fetch_array($rescur); $nmc=$rcur["nom_c"];
				
				switch ($opcion) {
				  case '1' : if ($rpr["nomapo_al"]!=$sap) { 
				  				$sap=$rpr["nomapo_al"]; 
								echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$vp; ++$vp;
								echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$sap; 
							 } else echo '<tr><td colspan="2">&nbsp;';  break;
				  case '2' : if ($rpr["nompad_al"]!=$sap) { 
				  				$sap=$rpr["nompad_al"]; 
								echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$vp; ++$vp;
								echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$sap; 
							 } else echo '<tr><td colspan="2">&nbsp;';  break;
				  case '3' : if ($rpr["nommad_al"]!=$sap) { 
				  				$sap=$rpr["nommad_al"]; 
								echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$vp; ++$vp;
								echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$sap; 
							 } else echo '<tr><td colspan="2">&nbsp;';  break;
				  case '4' : if ($rpr["nommad_al"]!=$sap) { 
				  				$sap=$rpr["nommad_al"]; 
								echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$vp; ++$vp;
								echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'.$sap; 
							 } else echo '<tr><td colspan="2">&nbsp;';  break;
				}            
	   			echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $rpr["apell_al"].' '.$rpr["apmat_al"].', '.$rpr["nomb_al"];
		   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				echo $nmc;
				if ($lin>60) {
					echo '</table>';
					echo '<H1 class=SaltoDePagina> </H1>';
					$lin=1;
				}
			}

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