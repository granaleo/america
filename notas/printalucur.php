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

     $a=0;
     $q=$w=" ";
     do {
        $q=substr($sel1,$a,1);
        if ($q!="-"){
           $w.=$q;
           ++$a;
           }
        } while ($q!="-");
        $codte=$w; ++$a;
        $q=substr($sel1,$a,1);
        $codgr=$q;++$a;
        $q=substr($sel1,$a,1);
        $codle=$q;

$codte=trim($codte); 
$codgr=trim($codgr); 
$codle=trim($codle); 
$sqlcurso = "SELECT * FROM cursos WHERE coden_c='$codte' AND nrocur_c='$codgr' and letcur_c='$codle'"; 
$rscurso = mysql_query($sqlcurso,$conn); 
$resultcurso=mysql_db_query($base,$sqlcurso);
$rowcurso=mysql_fetch_array($resultcurso);
$nomcur=$rowcurso["nom_c"];

?>
<table width="98%" border="0">
  <tr> 
    <td width="10%" rowspan="3"><div align="center"><img src="images/logoi.gif" width="200" height="130"></div></td>
    <td height="85" colspan="3"> <div align="center"><strong><?php print $nomin ?></strong></div></td>
  </tr>
  <tr> 
    <td height="20" colspan="3"> <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  print $dirin ?>
        <font face="Geneva, Arial, Helvetica, sans-serif"> &nbsp;&nbsp;&nbsp;&nbsp;Comuna: 
        <?php  print $comin ?>
        </font></font><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="3"><div align="center"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        </font><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>
        <?php  	$dias = array("Monday"    => "Lunes"     ,"Lunes"     => "Monday", 
				  "Tuesday"   => "Martes"    ,"Martes"    => "Tuesday", 
				  "Wednesday" => "Miercoles" ,"Miercoles" => "Wednesday", 
				  "Thursday"  => "Jueves"    ,"Jueves"    => "Thursday", 
				  "Friday"    => "Viernes"   ,"Viernes"   => "Friday", 
				  "Saturday"  => "Sabado"    ,"Sabado"    => "Saturday", 
				  "Sunday"    => "Domingo"   ,"Domingo"   => "Sunday" ); 

	$mes = array("January"   =>"Enero"      ,"Enero"      => "January", 
				 "February"  =>"Febrero"    ,"Febrero"    => "February", 
				 "March"     =>"Marzo"      ,"Marzo"      => "March", 
				 "April"     =>"Abril"      ,"Abril"      => "April", 
				 "May"       =>"Mayo"       ,"Mayo"       => "May", 
				 "June"      =>"Junio"      ,"Junio"      => "June", 
				 "July"      =>"Julio"      ,"Julio"      => "July", 
				 "August"    =>"Agosto"     ,"Agosto"     => "August", 
				 "September" =>"Septiembre" ,"Septiembre" => "September", 
				 "October"   =>"Octubre"    ,"Octubre"    => "October", 
				 "November"  =>"Noviembre"  ,"Noviembre"  => "November", 
				 "December"  =>"Diciembre"  ,"Diciembre"  => "December"); 
	$fecha = $dias[date("l")] . ", " .date("d"). " de ". $mes[date("F")]. " ".date("Y");  print $fecha;  print " "; print (date("h:i:s A"));
?>
        </strong></font><font size="2"></font></font></div></td>
  </tr>
  <tr> 
    <td colspan="4">&nbsp;&nbsp;&nbsp;&nbsp;<font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Informe 
      de Alumnos ( <?php echo $nomcur;
	   ?> )</strong></font></td>
  </tr>
  <tr> 
    <td colspan="4"> 
      <?
if ($orden==1)  $sqlalu = "SELECT * FROM alumnos where codcur_al='$sel1' Order by nrolis_al"; 
else   $sqlalu = "SELECT * FROM alumnos where codcur_al='$sel1' Order by apell_al, apmat_al, nomb_al"; 
$resalu=mysql_db_query($base,$sqlalu);
echo '<table width="100%" >';
$i=$a=1;
while ($row=mysql_fetch_array($resalu)) {
    if ($a==1) {
       echo '<tr border=1>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
       print "Lista";
       echo '</td>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
       print "Nombre del AlumnoO";
       echo '</td>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
       print "Direccion familiar";
       echo '</td>';

       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "R.U.N.";
       echo '</td>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "Sexo";
       echo '</td>';

       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print "Matric";
       echo '</td>';
     //  echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print "Fec.Nac.";
     //  echo '</td>';
     //  echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "Fec.Ing.";
     //  echo '</td>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "Fec.Ret.";
       echo '</td>';

       echo '</tr>';	
	   $a=0;
	}
    echo '<tr>';
    echo '<td width="5%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["nrolis_al"];
    echo '</td>';
    echo '<td width="25%"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["apell_al"].' '.$row["apmat_al"].", ".$row["nomb_al"];
    echo '</td>';
    echo '<td width="25%"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["dire_al"];
    echo '</td>';

    echo '<td width="10%"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["rut_al"];
    echo '</td>';
    echo '<td width="3%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["sexo_al"];
    echo '</td>';

    echo '<td width="10%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["matr_al"]; 
    echo '</td>';
   // echo '<td width="10%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print cambia_normal($row["fecnac_al"]); 
   // echo '</td>';
   // echo '<td width="10%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print cambia_normal($row["fecing_al"]);  
   // echo '</td>';
    echo '<td width="10%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  if  (substr($row["fecret_al"],5,2)!=0) print cambia_normal($row["fecret_al"]);  
    echo '</td>';

    echo '</tr>';
    ++$i;

} 

echo '</table>';

?>
    </td>
  </tr>
  <tr> 
    <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong> </strong></font> 
    </td>
    <td width="54%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
  </tr>
</table>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>