<html>
<head>
<title>Carta de Bienvenida al Sistemas de notas electronico</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<? //<LINK href="estilo.css" rel=stylesheet > ?>
 <style type="text/css">
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 20px;
}
.Estilo11 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
}
.Estilo12 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
}
.Es2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
-->

</STYLE>
</head>


<?php
$fec2=date("d").'/'.date("m").'/'.date("Y");
$fec=date("Y").'/'.date("m").'/'.date("d");
$hor=date("H").':'.date("i").':'.date("s");
include('sqlconect.php'); include('fecha.php');

$sqlin = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$anno=$rowin["ano_par"];
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$cdad=$rowin["cdad1"];
$nmdir=$rowin["nomd1"].', '.$rowin["appatd1"].' '.$rowin["apmatd1"];

 	     $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];

$mes = array("01"  =>"Enero"      ,"Enero"      => "01", 
			 "02"  =>"Febrero"    ,"Febrero"    => "02", 
			 "03"  =>"Marzo"      ,"Marzo"      => "03", 
			 "04"  =>"Abril"      ,"Abril"      => "04", 
			 "05"  =>"Mayo"       ,"Mayo"       => "05", 
			 "06"  =>"Junio"      ,"Junio"      => "06", 
			 "07"  =>"Julio"      ,"Julio"      => "07", 
			 "08"  =>"Agosto"     ,"Agosto"     => "08", 
			 "09"  =>"Septiembre" ,"Septiembre" => "09", 
			 "10"  =>"Octubre"    ,"Octubre"    => "10", 
			 "11"  =>"Noviembre"  ,"Noviembre"  => "11", 
			 "12"  =>"Diciembre"  ,"Diciembre"  => "12"); 
$paso=1;
  for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:   $codalu=$codalu1;  if (isset($che1))$nro=$che1; else $nro=0;  break;
        case 2:   $codalu=$codalu2;  if (isset($che2))$nro=$che2; else $nro=0; break;
        case 3:   $codalu=$codalu3;  if (isset($che3))$nro=$che3; else $nro=0; break;
        case 4:   $codalu=$codalu4;  if (isset($che4))$nro=$che4; else $nro=0; break;
        case 5:   $codalu=$codalu5;  if (isset($che5))$nro=$che5; else $nro=0; break;
        case 6:   $codalu=$codalu6;  if (isset($che6))$nro=$che6; else $nro=0; break;
        case 7:   $codalu=$codalu7;  if (isset($che7))$nro=$che7; else $nro=0; break;
        case 8:   $codalu=$codalu8;  if (isset($che8))$nro=$che8; else $nro=0; break;
        case 9:   $codalu=$codalu9;  if (isset($che9))$nro=$che9; else $nro=0; break;
        case 10:  $codalu=$codalu10; if (isset($che10))$nro=$che10; else $nro=0; break;
        case 11:  $codalu=$codalu11; if (isset($che11))$nro=$che11; else $nro=0; break;
        case 12:  $codalu=$codalu12; if (isset($che12))$nro=$che12; else $nro=0; break;
        case 13:  $codalu=$codalu13; if (isset($che13))$nro=$che13; else $nro=0; break;
        case 14:  $codalu=$codalu14; if (isset($che14))$nro=$che14; else $nro=0; break;
        case 15:  $codalu=$codalu15; if (isset($che15))$nro=$che15; else $nro=0; break;
	    case 16:  $codalu=$codalu16; if (isset($che16))$nro=$che16; else $nro=0; break;
  	    case 17:  $codalu=$codalu17; if (isset($che17))$nro=$che17; else $nro=0; break;
	    case 18:  $codalu=$codalu18; if (isset($che18))$nro=$che18; else $nro=0; break;
	    case 19:  $codalu=$codalu19; if (isset($che19))$nro=$che19; else $nro=0; break;
	    case 20:  $codalu=$codalu20; if (isset($che20))$nro=$che20; else $nro=0; break;
	    case 21:  $codalu=$codalu21; if (isset($che21))$nro=$che21; else $nro=0; break;
	    case 22:  $codalu=$codalu22; if (isset($che22))$nro=$che22; else $nro=0; break;
	    case 23:  $codalu=$codalu23; if (isset($che23))$nro=$che23; else $nro=0; break;
	    case 24:  $codalu=$codalu24; if (isset($che24))$nro=$che24; else $nro=0; break;
	    case 25:  $codalu=$codalu25; if (isset($che25))$nro=$che25; else $nro=0; break;
	    case 26:  $codalu=$codalu26; if (isset($che26))$nro=$che26; else $nro=0; break;
	    case 27:  $codalu=$codalu27; if (isset($che27))$nro=$che27; else $nro=0; break;
	    case 28:  $codalu=$codalu28; if (isset($che28))$nro=$che28; else $nro=0; break;
	    case 29:  $codalu=$codalu29; if (isset($che29))$nro=$che29; else $nro=0; break;
	    case 30:  $codalu=$codalu30; if (isset($che30))$nro=$che30; else $nro=0; break;
	    case 31:  $codalu=$codalu31; if (isset($che31))$nro=$che31; else $nro=0; break;
	    case 32:  $codalu=$codalu32; if (isset($che32))$nro=$che32; else $nro=0; break;
	    case 33:  $codalu=$codalu33; if (isset($che33))$nro=$che33; else $nro=0; break;
	    case 34:  $codalu=$codalu34; if (isset($che34))$nro=$che34; else $nro=0; break;
	    case 35:  $codalu=$codalu35; if (isset($che35))$nro=$che35; else $nro=0; break;
	    case 36:  $codalu=$codalu36; if (isset($che36))$nro=$che36; else $nro=0; break;
	    case 37:  $codalu=$codalu37; if (isset($che37))$nro=$che37; else $nro=0; break;
	    case 38:  $codalu=$codalu38; if (isset($che38))$nro=$che38; else $nro=0; break;
	    case 39:  $codalu=$codalu39; if (isset($che39))$nro=$che39; else $nro=0; break;
	    case 40:  $codalu=$codalu40; if (isset($che40))$nro=$che40; else $nro=0; break;				
	    case 41:  $codalu=$codalu41; if (isset($che41))$nro=$che41; else $nro=0; break;				  
	    case 42:  $codalu=$codalu42; if (isset($che42))$nro=$che42; else $nro=0; break;				  
	    case 43:  $codalu=$codalu43; if (isset($che43))$nro=$che43; else $nro=0; break;				  
	    case 44:  $codalu=$codalu44; if (isset($che44))$nro=$che44; else $nro=0; break;				  
	    case 45:  $codalu=$codalu45; if (isset($che45))$nro=$che45; else $nro=0; break;				  
	    case 46:  $codalu=$codalu46; if (isset($che46))$nro=$che46; else $nro=0; break;				  
	    case 47:  $codalu=$codalu47; if (isset($che47))$nro=$che47; else $nro=0; break;				  
	    case 48:  $codalu=$codalu48; if (isset($che48))$nro=$che48; else $nro=0; break;				  
	    case 49:  $codalu=$codalu49; if (isset($che49))$nro=$che49; else $nro=0; break;				  
	    case 50:  $codalu=$codalu50; if (isset($che50))$nro=$che50; else $nro=0; break;				  
	    case 51:  $codalu=$codalu51; if (isset($che51))$nro=$che51; else $nro=0; break;				  
	    case 52:  $codalu=$codalu52; if (isset($che52))$nro=$che52; else $nro=0; break;				  
	    case 53:  $codalu=$codalu53; if (isset($che53))$nro=$che53; else $nro=0; break;				  
	    case 54:  $codalu=$codalu54; if (isset($che54))$nro=$che54; else $nro=0; break;				  
	    case 55:  $codalu=$codalu55; if (isset($che55))$nro=$che55; else $nro=0; break;				  
     }
	 if ($nro==1) {
	 	 //echo $a.' '.$codalu.' '.'<br>';
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;

		 $ssql = "SELECT * FROM alumnos WHERE iden_al='$codalu'"; 
		 $result=mysql_db_query($base,$ssql);
		 $row=mysql_fetch_array($result);
  	 	 $ape=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
		 $rutt=$row["rut_al"];
		 $rutapo=$row["rutapo_al"];
		 $usu=substr($nomapo,0,3).rand(1000,9999);		 //number_format($a ,2 , "," ,".")
		 $pas=rand(10000,99999);		 //number_format($a ,2 , "," ,".")
		 $rut1=number_format(substr($rutt,0,strpos($rutt,'-')),0 , "," ,".").substr($rutt,strpos($rutt,'-'));
		 //$ina=$row["inasis_al"];$atr=$row["atraso_al"];
		 
  		 $uSQL="Select * From usuarios WHERE rutusu='$rutapo'";
		 $resu=mysql_db_query($base,$uSQL);
	     $ru=mysql_fetch_array($resu);
		 if ($ru) {
			 $usu=$ru["iden"];
			 $pas=$ru["pasw"];
		 } else {
				 $sql = "INSERT INTO usuarios (iden, nomb, pasw, tipo, rutusu, fecha, hora) ";
				 $sql .= "VALUES ('$usu', '$nomapo', '$pas', '4', '$rutapo', '$fec', '$hor')";
				 $result = mysql_query($sql);
		 }

		 
         echo '<table width="92%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td ><div class="Estilo1" >'.$nomin; //<img src="images/logo.gif" width="80" height="110"> ';
		 echo '</table>';

		 if ($row["sexo_al"]=="M") $sex='Alumno : ';
		 else  $sex='Alumna : '; 
         echo '<table width="85%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td  class="Estilo11">'.$sex.$ape;
		 echo '<td  class="Estilo12">Curso : '.$nmc;
		 echo '</table><br>';
		 
         echo '<table width="85%"  align="center" border="0" cellpadding="0" cellspacing="0">';
		 echo '<tr><td  class="Es2" valign="middle">Estimados Padres:<br><br>
		 Informamos a ustedes que ya está activo el Sistema de Gestión Académica el que pueden visitar desde Internet a través de nuestra página web. El objetivo principal de este sistema es dar mayor cobertura informativa sobre el avance de cada alumno en su rendimiento académico, con el objeto de ayudarle en su proceso de mejoramiento continuo.<br>
		 Junto con entregar la clave de acceso al sistema de notas, le informamos sobre algunos procedimientos que se deben tener en cuenta para el buen uso de éste. Solicitamos a ustedes  leerlas  atentamente;  cualquier duda o consulta estaremos gustosos de resolverla en el colegio.<br>
		 <strong><br>Sobre el uso del sistema:</strong><br>
		 <li>Para acceder al sistema de notas debe ingresar a la página de nuestro colegio www.colegiomontemar.cl</li>
		 <li>Luego ingresar al link “ PORTAL DE NOTAS” que se encuentra en el menú derecho de la página principal.</li>
		 <li>En el portal  de  notas  aparecen  dos espacios;  el primero indicado para revisar el calendario de pruebas y que no requiere clave de acceso, y el segundo, en donde usted debe ingresar su nombre de usuario y contraseña.</li>
		 <li>Finalmente, aparecerá automáticamente la vista de notas de su hijo o hijos.</li>
		 <li>El informe que aparece regularmente en esta vista de  notas  es por subsectores en donde se podrá apreciar las notas parciales y el promedio que lleva hasta el momento.</li>
						 <li>También los  padres  tienen acceso a otras informaciones como atrasos e inasistencias,  situación de biblioteca y anuncios enviados por su porofesor jefe o la Dirección del Colegio.</li><br>
		 <strong><br>Sobre seguridad</strong><br>
		 <li>La información contenida en el sistema de notas es privada, por lo tanto,  es  importante  que  usted  nos  ayude  a mantener esta confidencialidad siguiendo algunos procedimientos de seguridad básicos.</li>
		 <li>La clave de acceso y el usuario contenido en  este  documento  es de uso familiar,  pero  se  entrega  a  un  adulto responsable para su administración. Por ello, al entregar la clave a su hijo para que revise sus notas, deberá asegurarse de que él guarde la reserva y no comparta con otros su clave.</li>
				 <li>La clave contenida en este documento es la clave inicial, pero solicitamos a usted cambiarla a la brevedad posible por una que sea totalmente privada.</li>
		 <li>Para cambiar la clave usted encontrará dentro del portal de notas de su hijo un botón en donde podrá hacerlo.</li>
		 <li>Si por alguna razón usted olvida su clave, debe contactarse con el colegio para que le asignemos otra.</li>
		 <li>Para dudas sobre el funcionamiento del sistema, problemas técnicos de ingreso o solicitar clave de acceso,  se  debe contactar con su Profesor Jefe.</li></li><br>

<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Contraseña de la Familia :</strong><br>&nbsp;<br>





		 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Usuario :'.$usu.'<br>
		 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Contraseña :'.$pas.'<br>
		 ';
		 echo '</table><br><hr>';

		 echo '<table width="80%"border="0" align="center" cellspacing="0">';
		 echo '<tr><td><br>'; 
		 echo '<tr><td class="Es2" width="50%"><strong>Sr. Profesor :<br></strong><br>

		 		He recibido conforme la circular que indica el procedimiento para el uso del sistema de notas y  de la contraseña de acceso.<br>'; 
		 echo '<tr>'; 
		 echo '<td class="Estilo12">&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;';
		 echo '<tr>'; 
		 echo '<td class="Estilo12"><div align="left">NOMBRE Y FIRMA DEL APODERADO';
		 echo '<tr><td class="Estilo12"><br>Viña del Mar, '.substr($fec2,0,2).' de '.$mes[substr($fec2,3,2)].' '.substr($fec2,6,4); 

		 echo '</table>';
		 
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