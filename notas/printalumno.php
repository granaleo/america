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
?>
<table width="98%" border="0">
  <tr> 
    <td width="17%" rowspan="3"><div align="right"><img src="images/logoi.gif" width="200" height="130"></div></td>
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
    <td height="20" colspan="3">
<div align="center"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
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
      General de Alumnos ( 
      <?php
   	     switch ($opcion) {
           case '1' : print "Ordenado por Codigo de Alumnos";  break;
           case '2' : print "Ordenado por el nombre de los Alumnos";  break;
           case '3' : print "Ordenado por el RUN de los Alumnos";  break;
           case '4' : print "Ordenado por el Numero de Matricula";  break;
         }            
	   ?>
      )</strong></font></td>
  </tr>
  <tr> 
    <td colspan="4"> 
      <?

/*echo '<td>';*/
$base1=mysql_query("select * from alumnos"); 
$nroreg=mysql_num_rows($base1);
switch ($opcion) {
  case '1' : $sqlalu = "SELECT * FROM alumnos Order by iden_al";  break;
  case '2' : $sqlalu = "SELECT * FROM alumnos Order by apell_al, nomb_al";  break;
  case '3' : $sqlalu = "SELECT * FROM alumnos Order by rut_al";  break;
  case '4' : $sqlalu = "SELECT * FROM alumnos Order by matr_al";  break;
}            
$resalu=mysql_db_query($base,$sqlalu);
echo '<table width="100%" >';
$i=$a=1;
while ($row=mysql_fetch_array($resalu)) {
if ($row["codcur_al"]>2 ) {
    if ($a==1) {
       echo '<tr border=1>';
       echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
       print "Interno";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
       print "Nombre del Alumno";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "R.U.N.";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; print "Sexo";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print "Matr.";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print "Fec.Nac.";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';   print "Fec.Ing.";
       echo '</td>';
       echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';   print "Fec.Ret.";
       echo '</td>';

       echo '</tr>';	
	   $a=0;
	}
    echo '<tr>';
    echo '<td width="5%"><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["iden_al"];
    echo '</td>';
    echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
    print $row["apell_al"]." ".$row["apmat_al"].", ".$row["nomb_al"];
    echo '</td>';
    echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["rut_al"];
    echo '</td>';
    echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["sexo_al"];
    echo '</td>';

    echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print $row["matr_al"]; 
    echo '</td>';
    echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print cambia_normal($row["fecnac_al"]); 
    echo '</td>';
    echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print cambia_normal($row["fecing_al"]); 
    echo '</td>';
    echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';  print cambia_normal($row["fecret_al"]); 
    echo '</td>';

    echo '</tr>';
    ++$i;

	} 
}
echo '</table>';

?>
    </td>
  </tr>
  <tr> 
    <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong> </strong></font> 
    </td>
    <td width="46%">&nbsp;</td>
    <td width="17%">&nbsp;</td>
    <td width="20%">&nbsp;</td>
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