<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function llamar(cte,cnc,cle,col){ //v3.0
  eval("location='creacurso.php?cat="+cte+"&sele1="+cnc+"&sele2="+cle+"&col="+col+"'");
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Cursos</h2>
<table width="100%"  border="0">
  <tr> 
    <td>&nbsp;</td>
    <td><form name="form1" method="post" action="">
        <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
          <?
	  	      include('sqlconect.php');

	  $ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$tipense1=$row["tipense1"];
$tipense2=$row["tipense2"];
$tipense3=$row["tipense3"];
$tipense4=$row["tipense4"];
$tipense5=$row["tipense5"];
$tipense6=$row["tipense6"];
$tipense7=$row["tipense7"];
$tipense8=$row["tipense8"];


		  $activo=1;
		  $llave=0;
          //echo '<option value="0"> Seleccione Tipo de Enseñanza </option>';
          echo '<option value=cursos.php?cat=0&col=0>  Seleccione Tipo de Enseñanza</option>';
		  while ($activo!=0) {
		     switch ($activo) {
			       case 1: if (!$tipense1) { $activo=0; break 2;}
				           else { $llave=$tipense1;
						   break; }
			       case 2: if (!$tipense2) { $activo=0; break 2;}
				           else { $llave=$tipense2;
						   break; }						  				             
			       case 3: if (!$tipense3) { $activo=0; break 2;}
				           else { $llave=$tipense3;
						   break; }						  				             
			       case 4: if (!$tipense4) { $activo=0; break 2;}
				           else { $llave=$tipense4;
						   break; }						  				             
			       case 5: if (!$tipense5) { $activo=0; break 2;}
				           else{  $llave=$tipense5;
						   break; }						  				             
			       case 6: if (!$tipense6) { $activo=0; break 2;}
				           else { $llave=$tipense6;
						   break; }						  				             
			       case 7: if (!$tipense7) { $activo=0; break 2;}
				           else { $llave=$tipense7;
						   break; }						  				             
			       case 8: if (!$tipense8) { $activo=0; break 2;}
				           else { $llave=$tipense8;
						   break; }						  				             
			 }
             $enseSQL="SELECT * FROM ense WHERE cod_e='$llave'";
             $resense=mysql_db_query($base,$enseSQL);

             $rowense=mysql_fetch_array($resense);
             $cde=$rowense["cod_e"];
             $tpm=$rowense["tipmen"];
               
             echo '<option value=cursos.php?cat='.$cde.'&col='.$tpm ?>
          <?php  if ($cat==$cde) {echo "SELECTED";} echo'> '.$rowense["det_e"].'</option>';
			 ++$activo;
	    }			  


?>
        </select></font>
        </form></td>
  </tr>
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php 
	      switch ($col) {
	         case 1: include "opt1.php"; break;
	         case 2: include "opt2.php"; break;
	         case 3: include "opt3.php"; break;
	         case 4: include "opt4.php"; break;
	         case 5: include "opt5.php"; break;
	         case 6: include "opt6.php"; break;

	      }
	 ?>
      </font></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center">
      <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo "Curso creados a este tipo de Enseñanza <".$cat.">";

				   $sqlss="SELECT * FROM cursos where coden_c=$cat ORDER BY coden_c, nrocur_c, letcur_c";
				   $resss=mysql_db_query($base,$sqlss);
                   echo '<table width="90%" border="1"> <tr> <td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                   echo 'Codigos';
                   echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                   echo 'Nombre del Curso'; 
                   echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                   echo 'Profesor Jefe'; 
                   echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                   echo 'PlanyProg'; 				   
                   echo '</td><td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                   echo 'DecEval'; 				   
                   echo '</td></tr>';
                   while ($rowsts=mysql_fetch_array($resss)) {
				          $proje=$rowsts["prjecu_c"];
				          $SQLpro="SELECT * FROM profesor WHERE cod_pr='$proje'";
                          $respro=mysql_db_query($base,$SQLpro);
                          $rowpro=mysql_fetch_array($respro);
                          $nmp=$rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"];

                          echo '<tr class="vinculo" Onclick="llamar('.$rowsts["coden_c"].','.$rowsts["nrocur_c"].",'".$rowsts["letcur_c"]."'".','.$col.')">';
                          echo '<td><div align="center">';
                          echo $rowsts["coden_c"].'-'.$rowsts["nrocur_c"].$rowsts["letcur_c"];
                          echo '</td>';
                          echo '<td><div align="center">';
                          print $rowsts["nom_c"]; 
                          echo '</td>';
                          echo '<td><div align="center">';
                          print $nmp; 
                          echo '</td>';
                          echo '<td><div align="center">';
                          print $rowsts["decpla_c"]; 
                          echo '</td>';
                          echo '<td><div align="center">';
                          print $rowsts["deceva_c"]; 
                          echo '</td>';

                          echo '</tr>';

                   }
                   echo '</table>';

				 } 
	    ?>
      </font></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center"></div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
