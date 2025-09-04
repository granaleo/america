<?php
require('sqlconect.php');
?><head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 
function grabar(){
  var uno=document.planp.obliga.checked
   if (uno)   document.planp.obli.value = 1
   else       document.planp.obli.value = 0
   var uno=document.planp.asorel.checked
   if (uno)   document.planp.asrel.value = 1
   else       document.planp.asrel.value = 0
   var uno=document.planp.nrocon.checked
   if (uno)   document.planp.numcon.value = 1
   else       document.planp.numcon.value = 0
   var uno=document.planp.graldif.checked
   if (uno)   document.planp.gendif.value = 1
   else       document.planp.gendif.value = 0
   var uno=document.planp.ipro.checked
   if (uno)   document.planp.infpro.value = 1
   else       document.planp.infpro.value = 0

document.planp.submit()   
}
function eliminar(){
document.planp.vertipo.value = 1

document.planp.submit()   
}

function procesar(){
document.planp.submit()   
}

function volver(){
location.href = "planprog.php?cat=0&col=0";
}
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

</script> 

</head>
<?php
/*print $codplapro;
print $nivel;
print $subs;
print $graba;
*/
if ($nivel>0 && $graba>0 ){
     if ($graba==1) {
        $sqlss="SELECT * FROM subsecplan where codpp=$codplapro and codnivel=$nivel and codss=$subs";
        $resss=mysql_db_query($base,$sqlss);
        $rowss=mysql_fetch_array($resss);
        $ordlib=$rowss["corord"];
	    $obli=$rowss["subsobli"];
	    $asorel=$rowss["subsasorel"];
	    $numcon=$rowss["subsnumcon"];
	    $gendif=$rowss["subsgerdif"];
	    $infpro=$rowss["subsinpro"];
	 } else {
  	        if ($graba==2) {
			    $graba=0;
			    if ($vertipo==1){
				    $sql = "DELETE FROM subsecplan WHERE codpp='$codplapro' and codnivel='$nivel' and codss='$subs'";
		            $result = mysql_query($sql);
				}
				else {
		           $sqlss="SELECT * FROM subsecplan where codpp=$codplapro and codnivel=$nivel and codss=$subs";
                   $resss=mysql_db_query($base,$sqlss);
                   $rowss=mysql_fetch_array($resss);
                   if (!$rowss) {
   	                  $sql = "INSERT INTO subsecplan (corord, codpp, codnivel, codss, subsobli, subsinpro, subsasorel, subsnumcon, subsgerdif) ";
  	                  $sql .= "VALUES ('$ordlib', '$codplapro', '$nivel', '$subs', '$obli', '$infpro', '$asorel', '$numcon', '$gendif')";
	                  $result = mysql_query($sql);
                   } else {	 		  
   	                   $sql = "UPDATE subsecplan SET corord='$ordlib', subsobli='$obli', subsinpro='$infpro', 
			                    subsasorel='$asorel', subsnumcon='$numcon', subsgerdif='$gendif'
								WHERE codpp='$codplapro' and codnivel='$nivel' and codss='$subs'";
	                   $result = mysql_query($sql);
                   }
				}
			}
	 }
}
$ssql = "SELECT * FROM planprog WHERE codplapro='$codplapro'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$decplapro=$row["decplapro"];
$fecplapro=$row["fecplapro"]; 
$detpp=$row["detpp"]; 
$tipnivpp1=$row["tipnivpp1"];
$tipnivpp2=$row["tipnivpp2"];
$tipnivpp3=$row["tipnivpp3"];
$tipnivpp4=$row["tipnivpp4"];
if (!$row)
{
include ('planprog.php');
exit;
 }
?>

<form action="subsecplan.php?nivel=$nivel&subs=$subs&codplapro=$codplapro&graba=$graba" method="post" name="planp">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Planes y Programas </h2>
  <h3>&nbsp;&nbsp;&nbsp; Edici&oacute;n de Subsectores de cada Plan</h3>
  <table width="97%" border="0">
    <tr> 
      <td><div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="2"> <div align="left"> <font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><?php echo $codplapro  ?> 
          <input name="codplapro" type="hidden" value="<?php echo $codplapro ?>">
          </strong></font> </div></td>
      <td width="49%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Numero 
          decreto :</font></div></td>
      <td colspan="2"><font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><?php echo $decplapro  ?></strong></font></td>
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha :</font> 
        <font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><?php echo $fecplapro  ?></strong></font> 
      </td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Niveles 
          y/o grados :</font></p></td>
      <td colspan="3"><font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><?php echo $detpp ?></strong></font> 
      </td>
    </tr>
    <tr> 
      <td colspan="4"><div align="center"><font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Niveles 
          del Plan y Programa </strong></font></div></td>
    </tr>
    <tr> 
      <td colspan="4"> <div align="center"> <font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><font color="#000066"> 
          <?php  
	   $array[0]=" ";
	   $array[1]="NB1";
	   $array[2]="NB2";
	   $array[3]="NB3";
	   $array[4]="NB4";
	   $array[5]="NB5";
	   $array[6]="NB6";
	   $array[7]="I Nivel";
	   $array[8]="II Nivel";
	   $array[9]="III Nivel";
	   $array[10]="Iº Medio";
	   $array[11]="IIº Medio";
	   $array[12]="IIIº Medio";
	   $array[13]="IVº Medio";
	   $array[14]="1º Ciclo";
	   $array[15]="2º Ciclo";
	   $nivel=ltrim($nivel);
       echo '<select name="nivel">';
       echo '<option value="0"> Elija el nivel</option>';
	   if ($tipnivpp1>0) { echo '<option value='.$tipnivpp1 ?>
          <?php if ($nivel==$tipnivpp1) {echo "SELECTED";} ?>
          <?php echo '>'.$array[$tipnivpp1].'</option>'; }
	   if ($tipnivpp2>0) { echo '<option value='.$tipnivpp2 ?> 
          <?php if ($nivel==$tipnivpp2) {echo "SELECTED";} ?>
          <?php echo '>'.$array[$tipnivpp2].'</option>'; }
	   if ($tipnivpp3>0) { echo '<option value='.$tipnivpp3 ?> 
          <?php if ($nivel==$tipnivpp3) {echo "SELECTED";} ?>
          <?php echo '>'.$array[$tipnivpp3].'</option>'; }
	   if ($tipnivpp4>0) { echo '<option value='.$tipnivpp4 ?> 
          <?php if ($nivel==$tipnivpp4) {echo "SELECTED";} ?>
          <?php echo '>'.$array[$tipnivpp4].'</option>'; }
	    ?> </font></strong></font></div></td>
    </tr>
    <tr> 
      <td colspan="4"><div align="center"><font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong> 
          <?php  if ($nivel>0) {
              	   echo "Subsectores del nivel :".$array[$nivel];

				   $sqlss="SELECT * FROM subsecplan where codpp=$codplapro and codnivel=$nivel ORDER BY codpp, codnivel, corord";
				   $resss=mysql_db_query($base,$sqlss);
                   echo '<table border="1">';
                   while ($rowsts=mysql_fetch_array($resss)) {
                          echo '<tr>';
                          echo '<td>';
                          echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                          print $rowsts["corord"];
                          echo '</td>';						  
                          echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                          print $rowsts["codss"];
						  $cod1=$rowsts["codss"];
						  $subsobli=$rowsts["subsobli"];
                          $sqlsub="SELECT * FROM subsectores where codsubs=$cod1";
                          $restsub=mysql_db_query($base,$sqlsub);					   
      				      $rowsubs=mysql_fetch_array($restsub);
                          echo '</td>';
                          echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
                          print $rowsubs["nomsubs"]; 
                          echo '</td>';
                          echo '<td>';
                          if ($subsobli==1){ echo '<font  face=Webdings>a</font>'; }
						  else { echo'&nbsp;' ;}
                          echo '</td>';

                          echo '</tr>';

                   }
                   echo '</table>';

				 } 
	    ?>
          </strong></font></div></td>
    </tr>
    <tr valign="bottom"> 
      <td height="20" colspan="4"> <div align="center"><font color="#000033" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php 
		 if ($nivel>0) { 
   	    	echo '<br>';
   	    	echo 'Seleccione el Subsector que desea incorporar <br>';
            $sqlssb="Select * From subsectores Order By nomsubs";
            $ressb=mysql_db_query($base,$sqlssb);
			echo '<form name="form1" method="post" action="">';
            echo '<select onChange="MM_jumpMenu(this,0)" name=subs';
             echo '<option value="0"> Busqueda de Subsectores';
            while ($rowssb=mysql_fetch_array($ressb))
            {
  			  $codss=$rowssb["codsubs"];
              echo '<option value=subsecplan.php?codplapro='.$codplapro.'&nivel='.$nivel.'&subs='.$codss.'&graba=1'; ?>
          <?php  if ($subs==$codss) {echo "SELECTED";} echo'>'.substr($rowssb["nomsubs"],0,60).' ('.$codss.')';
            }
//			echo '</select>';
//			echo '</form>';
          }

		?>
          </font></div></td>
    </tr>
    <tr> 
      <td height="26" colspan="4"> <div align="center"> <font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php 
if ($nivel>0 && $graba>0) { 
   echo 'Orden Respecto al Acta :';
   echo '<select name="ordlib">';
   for($i = 0; $i < 25; $i++){

       echo '<option value='.$i; ?>
          <?php  if ($i==$ordlib) {echo "SELECTED";} echo'>'.$i.'</option>';
   }
   echo '</select>';
   echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
   echo 'Subsector obligatorio';
   echo '<input '?>
          <?php if (!(strcmp($obli,1))) {echo "checked";} echo' type="checkbox" name="obliga" value="1" id="obliga">';
   echo '<input name="obli" type="hidden" value='.$obli.'> ';
}
?>
          </font></div></td>
    </tr>
    <tr> 
      <td height="26" colspan="4"><div align="center"> <font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php
	  if ($nivel>0 && $graba>0) { 

	     echo 'Asociado a Religión :';
        echo '<input '?>
          <?php if (!(strcmp($asorel,1))) {echo "checked";} echo' type="checkbox" name="asrel" value="1" id="asrel">';
        echo '<input name="asorel" type="hidden" value='.$asorel.'> ';
	     echo '&nbsp;&nbsp;&nbsp;&nbsp;Numeros(on)/Conceptos(off) :';
        echo '<input '?>
          <?php if (!(strcmp($numcon,1))) {echo "checked";} echo' type="checkbox" name="nrocom" value="1" id="nrocon">';
        echo '<input name="numcon" type="hidden" value='.$numcon.'> ';

		}

	  ?>
          </font></div></td>
    </tr>
    <tr> 
      <td height="26" colspan="4"> <div align="center"> <font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php
		  $vertipo=0;

	  	  if ($nivel>0 && $graba>0) { 

	  	     echo 'Formación General(on)/Diferenciada(off) :';
             echo '<input '?>
          <?php if (!(strcmp($gendif,1))) {echo "checked";} echo' type="checkbox" name="graldif" value="1" id="graldif" >';
             echo '<input name="gendif" type="hidden" value='.$gendif.'> ';
	  	     echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Influye Promedios :';
             echo '<input '?>
          <?php if (!(strcmp($infpro,1))) {echo "checked";} echo' type="checkbox" name="ipro" value="1" id="irpo" >';
             echo '<input name="infpro" type="hidden" value='.$infpro.'> ';
			 $graba=2;
           }
	  ?>
          </font></div></td>
    </tr>
    <tr> 
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        <input name="graba" type="hidden" value="<?php echo $graba ?>">
        <input name="subs" type="hidden" value="<?php echo $subs ?>">
        <input name="vertipo" type="hidden" value="<?php echo $vertipo ?>">

        </font></td>
    </tr>
    <tr> 
      <td colspan="4"> <div align="center"> 
        <?php
	    if ($graba==0)   echo '<input name="gra" type="text" class="tituloprimernivel"  id="gra"  onClick="procesar()"  value="    Procesar" size="12">';
		else {
		echo '<input name="gra" type="text" class="tituloprimernivel"  id="gra"  onClick="grabar()"  value="    Grabar" size="12">';
		echo '&nbsp;<input name="eli" type="text" class="tituloprimernivel"  id="eli"  onClick="eliminar()"  value="   Eliminar" size="12">';
		}
		
	   ?>
        <input name="vol" type="text" class="tituloprimernivel" id="vol3" onClick="volver()
" value="  Volver" size="10">
        </div></td>
    </tr>
  </table>

<p>&nbsp;</p></form>