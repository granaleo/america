<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 
function grabar(){
document.curso.eli.value = 0
   document.curso.submit() 
  
}
function borrar(){
document.curso.eli.value = 2
  document.curso.submit()   
}

function volver(){
location.href = "cursos.php?cat=$cat&col=$col";
}

</script> 

</head>

<?php
$eli=0;
/*print $cat;
print $sele1;
print $sele2;*/
include('sqlconect.php');
$ssql = "SELECT * FROM cursos WHERE coden_c='$cat' AND nrocur_c='$sele1' AND letcur_c='$sele2'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$rowcur=mysql_fetch_array($result);
$decpla_c=$rowcur["decpla_c"]; 
$deceva_c=$rowcur["deceva_c"]; 
$prjecu_c=$rowcur["prjecu_c"]; 
$emite_c=$rowcur["emite_c"]; 
$vaca_c=$rowcur["vaca_c"]; 
$sececo_c=$rowcur["sececo_c"]; 
$trab1_c=$rowcur["trab1_c"]; 
$trab2_c=$rowcur["trab2_c"]; 
$trab3_c=$rowcur["trab3_c"]; 

$sqlniv = "SELECT * FROM niveles WHERE cod_nivel='$cat' AND grado='$sele1'"; 
$resniv=mysql_db_query($base,$sqlniv);
$rowniv=mysql_fetch_array($resniv);
$nivel=$rowniv["nivel"];
$descrip=$rowniv["descrip"];
$desc_nivel=$rowniv["desc_nivel"];
$nom_c=$descrip.' "'.$sele2.'"'.' ('.$desc_nivel.')';
if (!$rowcur)
{  $reg="s";
   
 }
else { $reg="n"; }

?>
<form action="gracurso.php" method="post" name="curso">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Cursos</h2>
  <table width="100%" border="0">
    <tr> 
      <td width="30%"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          Interno : </font></div></td>
      <td width="70%"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php  echo $cat.'-'.$sele1.$sele2; ?>
          <input name="cat" type="hidden" value="<?php echo $cat; ?>">
          <input name="sele1" type="hidden" value="<?php echo $sele1; ?>">
          <input name="sele2" type="hidden" value="<?php echo $sele2; ?>">
          <input name="col" type="hidden" value="<?php echo $col; ?>">
          </font></div></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Descripci&oacute;n 
          :</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php echo $nom_c; 	 ?> 
        <input name="nom_c" type="hidden" value="<?php echo $nom_c; ?>">
        <input name="desc_nivel" type="hidden" value="<?php echo $desc_nivel; ?>">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;Profesor 
          Jefe :</font></div></td>
      <td> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="cod_pr">
          <?
        $SQLpro="Select * From profesor Order By appat_pr";
        $respro=mysql_db_query($base,$SQLpro);
        while ($rowpro=mysql_fetch_array($respro)) {
          $profe=$rowpro["cod_pr"];
          $nompro=$rowpro["appat_pr"].' '.$rowpro["apmat_pr"].', '.$rowpro["nom_pr"];
          echo '<option value='.$profe ?>
          <?php if ($profe==$prjecu_c) {echo "SELECTED";} ?>
          <?php echo'>'.$nompro.'</option>';
          }
        ?> 
        </select>
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;Decreto 
          Plan Y Programa :</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="plapro">
          <?
        $SQLpp="Select * From planprog WHERE tipenspp1='$cat' AND  tipnivpp1='$nivel' OR
 											 tipenspp1='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp1='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp1='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp2='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp2='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp2='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp2='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp3='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp3='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp3='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp3='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp4='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp4='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp4='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp4='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp5='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp5='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp5='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp5='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp6='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp6='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp6='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp6='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp7='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp7='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp7='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp7='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp8='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp8='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp8='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp8='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp9='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp9='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp9='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp9='$cat' AND  tipnivpp4='$nivel' OR
 											 tipenspp10='$cat' AND  tipnivpp1='$nivel' OR											 
 											 tipenspp10='$cat' AND  tipnivpp2='$nivel' OR
 											 tipenspp10='$cat' AND  tipnivpp3='$nivel' OR
 											 tipenspp10='$cat' AND  tipnivpp4='$nivel'";

        $respp=mysql_db_query($base,$SQLpp);
        while ($rowpp=mysql_fetch_array($respp)) {
          $codplapro=$rowpp["codplapro"];
          $decplapro=$rowpp["decplapro"];
          $fecplapro=$rowpp["fecplapro"];		  
          $detpp=$rowpp["detpp"];		  

          echo '<option value='.$codplapro ?>
          <?php if ($codplapro==$decpla_c) {echo "SELECTED";} ?>
          <?php echo'>'.$decplapro.' del '.$fecplapro.' ('.$detpp.')</option>';
          }
        ?> 
        </select>
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;Decreto 
          de Evaluaci&oacute;n :</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="deceva">
          <?
        $SQLde="Select * From decretoeva WHERE tipens1='$cat' and  tipnivde1='$nivel' OR
		                                       tipens1='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens1='$cat' and  tipnivde3='$nivel' OR
		                                       tipens1='$cat' and  tipnivde3='$nivel' OR
		                                       tipens1='$cat' and  tipnivde4='$nivel' OR
		                                       tipens1='$cat' and  tipnivde5='$nivel' OR
		                                       tipens1='$cat' and  tipnivde6='$nivel' OR
		                                       tipens1='$cat' and  tipnivde7='$nivel' OR
											   tipens2='$cat' and  tipnivde1='$nivel' OR
		                                       tipens2='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens2='$cat' and  tipnivde3='$nivel' OR
		                                       tipens2='$cat' and  tipnivde3='$nivel' OR
		                                       tipens2='$cat' and  tipnivde4='$nivel' OR
		                                       tipens2='$cat' and  tipnivde5='$nivel' OR
		                                       tipens2='$cat' and  tipnivde6='$nivel' OR
		                                       tipens2='$cat' and  tipnivde7='$nivel' OR
											   tipens3='$cat' and  tipnivde1='$nivel' OR
		                                       tipens3='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens3='$cat' and  tipnivde3='$nivel' OR
		                                       tipens3='$cat' and  tipnivde3='$nivel' OR
		                                       tipens3='$cat' and  tipnivde4='$nivel' OR
		                                       tipens3='$cat' and  tipnivde5='$nivel' OR
		                                       tipens3='$cat' and  tipnivde6='$nivel' OR
		                                       tipens3='$cat' and  tipnivde7='$nivel' OR
											   tipens4='$cat' and  tipnivde1='$nivel' OR
		                                       tipens4='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens4='$cat' and  tipnivde3='$nivel' OR
		                                       tipens4='$cat' and  tipnivde3='$nivel' OR
		                                       tipens4='$cat' and  tipnivde4='$nivel' OR
		                                       tipens4='$cat' and  tipnivde5='$nivel' OR
		                                       tipens4='$cat' and  tipnivde6='$nivel' OR
		                                       tipens4='$cat' and  tipnivde7='$nivel' OR
											   tipens5='$cat' and  tipnivde1='$nivel' OR
		                                       tipens5='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens5='$cat' and  tipnivde3='$nivel' OR
		                                       tipens5='$cat' and  tipnivde3='$nivel' OR
		                                       tipens5='$cat' and  tipnivde4='$nivel' OR
		                                       tipens5='$cat' and  tipnivde5='$nivel' OR
		                                       tipens5='$cat' and  tipnivde6='$nivel' OR
		                                       tipens5='$cat' and  tipnivde7='$nivel' OR
											   tipens6='$cat' and  tipnivde1='$nivel' OR
		                                       tipens6='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens6='$cat' and  tipnivde3='$nivel' OR
		                                       tipens6='$cat' and  tipnivde3='$nivel' OR
		                                       tipens6='$cat' and  tipnivde4='$nivel' OR
		                                       tipens6='$cat' and  tipnivde5='$nivel' OR
		                                       tipens6='$cat' and  tipnivde6='$nivel' OR
		                                       tipens6='$cat' and  tipnivde7='$nivel' OR
											   tipens7='$cat' and  tipnivde1='$nivel' OR
		                                       tipens7='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens7='$cat' and  tipnivde3='$nivel' OR
		                                       tipens7='$cat' and  tipnivde3='$nivel' OR
		                                       tipens7='$cat' and  tipnivde4='$nivel' OR
		                                       tipens7='$cat' and  tipnivde5='$nivel' OR
		                                       tipens7='$cat' and  tipnivde6='$nivel' OR
		                                       tipens7='$cat' and  tipnivde7='$nivel' OR
											   tipens8='$cat' and  tipnivde1='$nivel' OR
		                                       tipens8='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens8='$cat' and  tipnivde3='$nivel' OR
		                                       tipens8='$cat' and  tipnivde3='$nivel' OR
		                                       tipens8='$cat' and  tipnivde4='$nivel' OR
		                                       tipens8='$cat' and  tipnivde5='$nivel' OR
		                                       tipens8='$cat' and  tipnivde6='$nivel' OR
		                                       tipens8='$cat' and  tipnivde7='$nivel' OR
											   tipens9='$cat' and  tipnivde1='$nivel' OR
		                                       tipens9='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens9='$cat' and  tipnivde3='$nivel' OR
		                                       tipens9='$cat' and  tipnivde3='$nivel' OR
		                                       tipens9='$cat' and  tipnivde4='$nivel' OR
		                                       tipens9='$cat' and  tipnivde5='$nivel' OR
		                                       tipens9='$cat' and  tipnivde6='$nivel' OR
		                                       tipens9='$cat' and  tipnivde7='$nivel' OR
											   tipens10='$cat' and  tipnivde1='$nivel' OR
		                                       tipens10='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens10='$cat' and  tipnivde3='$nivel' OR
		                                       tipens10='$cat' and  tipnivde3='$nivel' OR
		                                       tipens10='$cat' and  tipnivde4='$nivel' OR
		                                       tipens10='$cat' and  tipnivde5='$nivel' OR
		                                       tipens10='$cat' and  tipnivde6='$nivel' OR
		                                       tipens10='$cat' and  tipnivde7='$nivel' OR
											   tipens11='$cat' and  tipnivde1='$nivel' OR
		                                       tipens11='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens11='$cat' and  tipnivde3='$nivel' OR
		                                       tipens11='$cat' and  tipnivde3='$nivel' OR
		                                       tipens11='$cat' and  tipnivde4='$nivel' OR
		                                       tipens11='$cat' and  tipnivde5='$nivel' OR
		                                       tipens11='$cat' and  tipnivde6='$nivel' OR
		                                       tipens11='$cat' and  tipnivde7='$nivel' OR
											   tipens12='$cat' and  tipnivde1='$nivel' OR
		                                       tipens12='$cat' and  tipnivde2='$nivel' OR											   
		                                       tipens12='$cat' and  tipnivde3='$nivel' OR
		                                       tipens12='$cat' and  tipnivde3='$nivel' OR
		                                       tipens12='$cat' and  tipnivde4='$nivel' OR
		                                       tipens12='$cat' and  tipnivde5='$nivel' OR
		                                       tipens12='$cat' and  tipnivde6='$nivel' OR
		                                       tipens12='$cat' and  tipnivde7='$nivel'";


        $resde=mysql_db_query($base,$SQLde);
        while ($rowde=mysql_fetch_array($resde)) {
          $coddeceva=$rowde["coddeceva"];
          $nrodeceva=$rowde["nrodeceva"];
          $fecdeceva=$rowde["fecdeceva"];		  
          $detdeceva=$rowde["detdeceva"];		  

          echo '<option value='.$coddeceva ?>
          <?php if ($coddeceva==$deceva_c) {echo "SELECTED";} ?>
          <?php echo'>'.$nrodeceva.' del '.$fecdeceva.' ('.$detdeceva.')</option>';
          }
        ?> 
        </select>
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"> 
          <p><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Total</font><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
            matricula x Curso:</font></p>
        </div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vaca_c" type="text" id="vaca_c" value="<?php  echo $vaca_c ?>" size="3" maxlength="3">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Enviar 
          curso al MINEDUC :</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input <?php if (!(strcmp($emite_c,"0"))) {echo "CHECKED";} ?> name="emite_c" type="radio" class="radio" value="0">
        Si &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        <input <?php if (!(strcmp($emite_c,"1"))) {echo "CHECKED";} ?> name="emite_c" type="radio" class="radio" value="1">
        No </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sector 
          Econ&oacute;mico y Especialidad:</font></div></td>
      <td><select name="sececo">
          <?
  if ($cat>361 && $sele1==3 || $cat>361 && $sele1==4) {
        $SQLde="Select * From sectoreco order by codes";
        $resde=mysql_db_query($base,$SQLde);
        while ($rowde=mysql_fetch_array($resde)) {
          $detse=$rowde["detse"];		  
          $codes=$rowde["codes"];		  
          $detes=$rowde["detes"];		  

          echo '<option value='.$codes ?>
          <?php if ($codes==$sececo_c) {echo "SELECTED";} ?>
          <?php echo'>'.$detse.' ---> '.$detes.'</option>';
          }
	} else {
	         echo '<option value=0> No corresponde</option>';

	}
        ?> </select></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">N&ordm; 
          D&iacute;as trabajados 1er Trim : </font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="trab1_c" type="text" id="trab1_c" value="<?php  echo $trab1_c ?>" size="3" maxlength="3">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">N&ordm; 
          D&iacute;as trabajados 2do Trim : </font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="trab2_c" type="text" id="trab2_c" value="<?php  echo $trab2_c ?>" size="3" maxlength="3">
        </font></td>
    </tr>
    <tr>
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">N&ordm; 
        D&iacute;as trabajados 3er Trim : </font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="trab3_c" type="text" id="trab3_c" value="<?php  echo $trab3_c ?>" size="3" maxlength="3" />
      </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg; ?>">
        <input name="eli" type="hidden" value="<?php echo $eli; ?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font> 
          <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="gra" type="button" class="marquesina"  id="gra"  onClick="grabar()"  value="Grabar" size="12">
          &nbsp;&nbsp; 
          <input name="borra" type="button" class="marquesina" id="borra" onClick="borrar()
" value="Borrar" size="10">
          &nbsp;&nbsp; 
          <input name="vol" type="button" class="marquesina" id="vol" onClick="volver()
" value="Volver" size="10">
          </font></div></td>
    </tr>
  </table>

<p>&nbsp;</p></form>