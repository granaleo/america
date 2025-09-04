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
function volver(){
location.href = "tipoen.php?cat=0&col=0";
}
function vercentro(){
   var uno=document.form2.centro.checked
   if (uno)   document.form2.cenpad.value = 1
   else       document.form2.cenpad.value = 0
}
function verpersjuri(){
   var uno=document.form2.persjuri.checked
   if (uno)   document.form2.perjur.value = 1
   else       document.form2.perjur.value = 0
}

function grabar(){
   vercentro()
   verpersjuri()
   document.form2.submit() 
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Tipos de Ense&ntilde;anza</h2>
<table width="100%"  border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td><form name="form1" method="post" action="">
        <div align="center">
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');include('fecha.php');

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
          echo '<option value=tipoen.php?cat=0&col=0> Seleccione Tipo de Enseñanza</option>';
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
               
             echo '<option value=tipoen.php?cat='.$cde.'&col='.$tpm ?>
            <?php  if ($cat==$cde) {echo "SELECTED";} echo'> '.$rowense["det_e"].'</option>';
			 ++$activo;
	    }			  


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo '<form name="form2" action="gratien.php">';

              	   echo "Codigo interno del Tipo de Enseñanza <".$cat.">";
				   $sqlte="SELECT * FROM tipoense where cotien='$cat'";
				   $reste=mysql_db_query($base,$sqlte);
                   $rowste=mysql_fetch_array($reste);
				   if (!$rowste){ $reg="s"; }
                   else { $reg="n"; }
 		           $estipo=$rowste["estien"];
 		           $restien=$rowste["restien"];				   
 		           $fecreste=cambia_normal($rowste["fecreste"]);
 		           $resciete=$rowste["resciete"];				   				   				   				   
 		           $fecresci=cambia_normal($rowste["fecresci"]);  
 		           $cenpad=$rowste["centpadr"];  				   
 		           $perjur=$rowste["persjur"];  				   
 		           $nrogrdif=$rowste["nrogrdif"];  				   
 		           $hinima=$rowste["hinima"];
				   $hfinma=$rowste["hfinma"];
 		           $hinita=$rowste["hinita"];
				   $hfinta=$rowste["hfinta"];
 		           $hinimt=$rowste["hinimt"];
				   $hfinmt=$rowste["hfinmt"];
 		           $hinive=$rowste["hinive"];
				   $hfinve=$rowste["hfinve"];

				}   
	    ?>
      </font><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
      </font></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo "Estado :";
				   echo '<select name="estipo">';
				   echo '<option value="1" ' ?>
				   <?php  if ($estipo==1) {echo "SELECTED";} echo'> Funcionando </option>';
				   echo '<option value="3" ' ?>
				   <?php  if ($estipo==3) {echo "SELECTED";} echo'> Cerrado </option>';
				   echo '<option value="4" ' ?> 
				   <?php  if ($estipo==4) {echo "SELECTED";} echo'> Autorizado sin matricula </option>';
				   echo '</select>';
				}   
	    ?>
      </font></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo "Res. Autorizacion :";
				   echo '<input type="text" name="restien" size="6" maxlength="6" value="'.$restien.'">';
				   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
              	   echo 'de fecha :';
				   echo '<input type="text" name="fecreste" size="10" maxlength="10" value="'.$fecreste.'">';

				}   
	    ?>
      </font></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo "Res. de Cierre &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:";
				   echo '<input type="text" name="resciete" size="6" maxlength="6" value="'.$resciete.'">';
				   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
              	   echo "de fecha :";
				   echo '<input type="text" name="fecresci" size="10" maxlength="10" value="'.$fecresci.'">';

				}   
	    ?>
      </font></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
              	   echo "Nro de grupos Diferenciales &nbsp;:";
				   echo '<input type="text" name="nrogrdif" size="6" maxlength="6" value='.$nrogrdif.'>';

				}   
	    ?>
      </font></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
      <?php  if ($col>0) {
				   echo '<input '?> <?php if (!(strcmp($cenpad,1))) {echo "checked";} echo' type="checkbox" class="radio" name="centro" value="1" >';
				   echo '<input type="hidden" name="cenpad" value='.$cenpad.'>';
              	   echo '&nbsp;Centro de Padres';
				   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
				   echo '<input '?> <?php if (!(strcmp($perjur,1))) {echo "checked";} echo' type="checkbox" class="radio" name="persjuri" value="1" >';
              	   echo "&nbsp;Personalidad Juridica";
				   echo '<input type="hidden" name="perjur" value='.$perjur.'>';

				}   
	    ?>
      </font></td>
  </tr>
  <tr valign="bottom"> 
    <td height="43" colspan="2"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($col>0) {
              	   echo "Horario Mañana  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(desde):";
				   echo '<input type="text" name="hinima" size="8" maxlength="8" value='.$hinima.'>';
				   echo '&nbsp;&nbsp;(hasta) :';
				   echo '<input type="text" name="hfinma" size="8" maxlength="8" value='.$hfinma.'>';

				}   
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($col>0) {
              	   echo "Horario Tarde &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (desde):";
				   echo '<input type="text" name="hinita" size="8" maxlength="8" value='.$hinita.'>';
				   echo '&nbsp;&nbsp;(hasta) :';
				   echo '<input type="text" name="hfinta" size="8" maxlength="8" value='.$hfinta.'>';

				}   
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($col>0) {
              	   echo "Horario Mañana y Tarde (desde):";
				   echo '<input type="text" name="hinimt" size="8" maxlength="8" value='.$hinimt.'>';
				   echo '&nbsp;&nbsp;(hasta) :';
				   echo '<input type="text" name="hfinmt" size="8" maxlength="8" value='.$hfinmt.'>';

				}   
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  if ($col>0) {
              	   echo "Horario Vespertino&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (desde):";
				   echo '<input type="text" name="hinive" size="8" maxlength="8" value='.$hinive.'>';
				   echo '&nbsp;&nbsp;(hasta) :';
				   echo '<input type="text" name="hfinve" size="8" maxlength="8" value='.$hfinve.'>';
                   echo '<input name="reg" type="hidden" value='.$reg.'>';
                   echo '<input name="cat" type="hidden" value='.$cat.'>';

				}   
	    ?>
        </font></div></td>
  </tr>
  <tr valign="bottom"> 
    <td height="79" colspan="2"> 
      <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <?php  if ($col>0) {
              	   echo '<input name="gra" type="button" class="marquesina" id="gra"  onClick="grabar() "  value="Grabar" size="12">';
                   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                   echo '<input name="vol" type="button" class="marquesina" id="vol3" onClick="volver() " value="Volver" size="12">';
                   echo '</form>';
                }				   
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </td>
  </tr>
</table>

 