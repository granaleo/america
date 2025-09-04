<?php
require('sqlconect.php'); include('fecha.php');
?><head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

</script> 

</head>
<?php

function leer_ense ($var, $base) {
   $sqlpp = "SELECT * FROM ense WHERE cod_e='$var'"; 
   $respp=mysql_db_query($base,$sqlpp);
   $rowpp=mysql_fetch_array($respp);
   return $var=$rowpp["det_e"];
}
$ssql = "SELECT * FROM planprog WHERE codplapro='$codplapro'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$decplapro=$row["decplapro"];
$fecplapro=cambia_normal($row["fecplapro"]); 
$tipenspp1=$row["tipenspp1"];  $nom1=leer_ense($tipenspp1, $base);
$tipenspp2=$row["tipenspp2"];  $nom2=leer_ense($tipenspp2, $base);
$tipenspp3=$row["tipenspp3"];  $nom3=leer_ense($tipenspp3, $base);
$tipenspp4=$row["tipenspp4"];  $nom4=leer_ense($tipenspp4, $base);
$tipenspp5=$row["tipenspp5"];  $nom5=leer_ense($tipenspp5, $base);
$tipenspp6=$row["tipenspp6"];  $nom6=leer_ense($tipenspp6, $base);
$tipenspp7=$row["tipenspp7"];  $nom7=leer_ense($tipenspp7, $base);
$tipenspp8=$row["tipenspp8"];  $nom8=leer_ense($tipenspp8, $base);
$tipenspp9=$row["tipenspp9"];  $nom9=leer_ense($tipenspp9, $base);
$tipenspp10=$row["tipenspp10"];  $nom10=leer_ense($tipenspp10, $base);
$detpp=$row["detpp"]; 
$tipnivpp1=$row["tipnivpp1"];
$tipnivpp2=$row["tipnivpp2"];
$tipnivpp3=$row["tipnivpp3"];
$tipnivpp4=$row["tipnivpp4"];
$ciepp=$row["cierrepp"];

if (!$row)
{
 $reg="s";
 }
 else
 {
 $reg="n";
 }
?>

<form action="grabapp.php" method="post" name="alumno">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Planes y Programas</h2>
  <table width="97%" border="0">
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="2"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><?php echo $codplapro  ?> 
          <input name="codplapro" type="hidden" value="<?php echo $codplapro ?>">
          </strong></font> </div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Numero 
          decreto :</font></div></td>
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="decplapro" type="text" id="decplapro" value="<?php echo $decplapro ?>" size="7" maxlength="6">
        </font></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
        :</font> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecplapro" type="text" id="fecplapro" value="<?php echo $fecplapro ?>" size="11" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Niveles 
          y grados :</font></p></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="detpp" type="text" id="detpp"  value="<?php echo $detpp ?>" size="55" maxlength="55">
        </font></td>
    </tr>
    <tr valign="bottom"> 
      <td height="46" colspan="5"> <div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>&nbsp; 
          Tipos de Ense&ntilde;anza que afecta</strong></font></div></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Tipo 
          de Ense&ntilde;anza (1) :</font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp1" type="text" id="tipenspp1" value="<?php echo $tipenspp1  ?>" size="5" maxlength="4">
        <?php echo $nom1  ?></font></strong></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          (2) :</font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp2" type="text" id="tipenspp2" value="<?php echo $tipenspp2  ?>" size="5" maxlength="4">
        <?php echo $nom2
 ?> </font></strong></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          (3) :</font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp3" type="text" id="tipenspp3" value="<?php echo $tipenspp3 ?>" size="5" maxlength="4">
        <?php echo $nom3 ?> </font></strong></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(4) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp4" type="text" id="tipenspp4" value="<?php echo $tipenspp4  ?>" size="5" maxlength="4">
        <?php echo $nom4 ?> </font></strong></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(5) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp5" type="text" id="tipenspp5" value="<?php echo $tipenspp5  ?>" size="5" maxlength="4">
        <?php echo $nom5 ?> </font></strong></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(6) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp6" type="text" id="tipenspp6" value="<?php echo $tipenspp6 ?>" size="5" maxlength="4">
        <?php echo $nom6 ?> </font></strong></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(7) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp7" type="text" id="tipenspp7" value="<?php echo $tipenspp7  ?>" size="5" maxlength="4">
        <?php echo $nom7 ?> </font></strong></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(8) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp8" type="text" id="tipenspp8" value="<?php echo $tipenspp8  ?>" size="5" maxlength="4">
        <?php echo $nom8 ?> </font></strong></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(9) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp9" type="text" id="tipenspp9" value="<?php echo $tipenspp9  ?>" size="5" maxlength="4">
        <?php echo $nom9 ?> </font></strong></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"> <div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">(10) 
          : </font></div></td>
      <td colspan="3"><strong><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="tipenspp10" type="text" id="tipenspp10" value="<?php echo $tipenspp10  ?>" size="5" maxlength="4">
        <?php echo $nom10 ?> </font></strong></td>
    </tr>
    <tr valign="bottom"> 
      <td height="54" colspan="5"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><font color="#000033">&nbsp; 
        <font size="3">Niveles a los cuales afecta este decreto de Evaluaci&oacute;n</font></font></strong></font></td>
    </tr>
    <tr> 
      <td colspan="5">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <select name="tipnivpp1">
          <option value="0" <?php if (!(strcmp(0, $tipnivpp1))) {echo "SELECTED";} ?>> 
          </option>
          <option value="1" <?php if (!(strcmp(1, $tipnivpp1))) {echo "SELECTED";} ?>>NB1</option>
          <option value="2" <?php if (!(strcmp(2, $tipnivpp1))) {echo "SELECTED";} ?>>NB2</option>
          <option value="3" <?php if (!(strcmp(3, $tipnivpp1))) {echo "SELECTED";} ?>>NB3</option>
          <option value="4" <?php if (!(strcmp(4, $tipnivpp1))) {echo "SELECTED";} ?>>NB4</option>
          <option value="5" <?php if (!(strcmp(5, $tipnivpp1))) {echo "SELECTED";} ?>>NB5</option>
          <option value="6" <?php if (!(strcmp(6, $tipnivpp1))) {echo "SELECTED";} ?>>NB6</option>
          <option value="7" <?php if (!(strcmp(7, $tipnivpp1))) {echo "SELECTED";} ?>>I 
          Nivel</option>
          <option value="8" <?php if (!(strcmp(8, $tipnivpp1))) {echo "SELECTED";} ?>>II 
          Nivel </option>
          <option value="9" <?php if (!(strcmp(9, $tipnivpp1))) {echo "SELECTED";} ?>>III 
          Nivel </option>
          <option value="10" <?php if (!(strcmp(10, $tipnivpp1))) {echo "SELECTED";} ?>>I&ordm; 
          Medio</option>
          <option value="11" <?php if (!(strcmp(11, $tipnivpp1))) {echo "SELECTED";} ?>>II&ordm; 
          Medio</option>
          <option value="12" <?php if (!(strcmp(12, $tipnivpp1))) {echo "SELECTED";} ?>>III&ordm; 
          Medio</option>
          <option value="13" <?php if (!(strcmp(13, $tipnivpp1))) {echo "SELECTED";} ?>>IV&ordm; 
          Medio</option>
          <option value="14" <?php if (!(strcmp(14, $tipnivpp1))) {echo "SELECTED";} ?>>1&ordm; 
          Ciclo</option>
          <option value="15" <?php if (!(strcmp(15, $tipnivpp1))) {echo "SELECTED";} ?>>2&ordm; 
          Ciclo</option>
        </select> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <select name="tipnivpp2">
          <option value="0" <?php if (!(strcmp(0, $tipnivpp2))) {echo "SELECTED";} ?>> 
          </option>
          <option value="1" <?php if (!(strcmp(1, $tipnivpp2))) {echo "SELECTED";} ?>>NB1</option>
          <option value="2" <?php if (!(strcmp(2, $tipnivpp2))) {echo "SELECTED";} ?>>NB2</option>
          <option value="3" <?php if (!(strcmp(3, $tipnivpp2))) {echo "SELECTED";} ?>>NB3</option>
          <option value="4" <?php if (!(strcmp(4, $tipnivpp2))) {echo "SELECTED";} ?>>NB4</option>
          <option value="5" <?php if (!(strcmp(5, $tipnivpp2))) {echo "SELECTED";} ?>>NB5</option>
          <option value="6" <?php if (!(strcmp(6, $tipnivpp2))) {echo "SELECTED";} ?>>NB6</option>
          <option value="7" <?php if (!(strcmp(7, $tipnivpp2))) {echo "SELECTED";} ?>>I 
          Nivel</option>
          <option value="8" <?php if (!(strcmp(8, $tipnivpp2))) {echo "SELECTED";} ?>>II 
          Nivel </option>
          <option value="9" <?php if (!(strcmp(9, $tipnivpp2))) {echo "SELECTED";} ?>>III 
          Nivel </option>
          <option value="10" <?php if (!(strcmp(10, $tipnivpp2))) {echo "SELECTED";} ?>>I&ordm; 
          Medio</option>
          <option value="11" <?php if (!(strcmp(11, $tipnivpp2))) {echo "SELECTED";} ?>>II&ordm; 
          Medio</option>
          <option value="12" <?php if (!(strcmp(12, $tipnivpp2))) {echo "SELECTED";} ?>>III&ordm; 
          Medio</option>
          <option value="13" <?php if (!(strcmp(13, $tipnivpp2))) {echo "SELECTED";} ?>>IV&ordm; 
          Medio</option>
          <option value="14" <?php if (!(strcmp(14, $tipnivpp2))) {echo "SELECTED";} ?>>1&ordm; 
          Ciclo</option>
          <option value="15" <?php if (!(strcmp(15, $tipnivpp2))) {echo "SELECTED";} ?>>2&ordm; 
          Ciclo</option>
        </select> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <select name="tipnivpp3">
          <option value="0" <?php if (!(strcmp(0, $tipnivpp3))) {echo "SELECTED";} ?>> 
          </option>
          <option value="1" <?php if (!(strcmp(1, $tipnivpp3))) {echo "SELECTED";} ?>>NB1</option>
          <option value="2" <?php if (!(strcmp(2, $tipnivpp3))) {echo "SELECTED";} ?>>NB2</option>
          <option value="3" <?php if (!(strcmp(3, $tipnivpp3))) {echo "SELECTED";} ?>>NB3</option>
          <option value="4" <?php if (!(strcmp(4, $tipnivpp3))) {echo "SELECTED";} ?>>NB4</option>
          <option value="5" <?php if (!(strcmp(5, $tipnivpp3))) {echo "SELECTED";} ?>>NB5</option>
          <option value="6" <?php if (!(strcmp(6, $tipnivpp3))) {echo "SELECTED";} ?>>NB6</option>
          <option value="7" <?php if (!(strcmp(7, $tipnivpp3))) {echo "SELECTED";} ?>>I 
          Nivel</option>
          <option value="8" <?php if (!(strcmp(8, $tipnivpp3))) {echo "SELECTED";} ?>>II 
          Nivel </option>
          <option value="9" <?php if (!(strcmp(9, $tipnivpp3))) {echo "SELECTED";} ?>>III 
          Nivel </option>
          <option value="10" <?php if (!(strcmp(10, $tipnivpp3))) {echo "SELECTED";} ?>>I&ordm; 
          Medio</option>
          <option value="11" <?php if (!(strcmp(11, $tipnivpp3))) {echo "SELECTED";} ?>>II&ordm; 
          Medio</option>
          <option value="12" <?php if (!(strcmp(12, $tipnivpp3))) {echo "SELECTED";} ?>>III&ordm; 
          Medio</option>
          <option value="13" <?php if (!(strcmp(13, $tipnivpp3))) {echo "SELECTED";} ?>>IV&ordm; 
          Medio</option>
          <option value="14" <?php if (!(strcmp(14, $tipnivpp3))) {echo "SELECTED";} ?>>1&ordm; 
          Ciclo</option>
          <option value="15" <?php if (!(strcmp(15, $tipnivpp3))) {echo "SELECTED";} ?>>2&ordm; 
          Ciclo</option>
        </select> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <select name="tipnivpp4">
          <option value="0" <?php if (!(strcmp(0, $tipnivpp4))) {echo "SELECTED";} ?>> 
          </option>
          <option value="1" <?php if (!(strcmp(1, $tipnivpp4))) {echo "SELECTED";} ?>>NB1</option>
          <option value="2" <?php if (!(strcmp(2, $tipnivpp4))) {echo "SELECTED";} ?>>NB2</option>
          <option value="3" <?php if (!(strcmp(3, $tipnivpp4))) {echo "SELECTED";} ?>>NB3</option>
          <option value="4" <?php if (!(strcmp(4, $tipnivpp4))) {echo "SELECTED";} ?>>NB4</option>
          <option value="5" <?php if (!(strcmp(5, $tipnivpp4))) {echo "SELECTED";} ?>>NB5</option>
          <option value="6" <?php if (!(strcmp(6, $tipnivpp4))) {echo "SELECTED";} ?>>NB6</option>
          <option value="7" <?php if (!(strcmp(7, $tipnivpp4))) {echo "SELECTED";} ?>>I 
          Nivel</option>
          <option value="8" <?php if (!(strcmp(8, $tipnivpp4))) {echo "SELECTED";} ?>>II 
          Nivel </option>
          <option value="9" <?php if (!(strcmp(9, $tipnivpp4))) {echo "SELECTED";} ?>>III 
          Nivel </option>
          <option value="10" <?php if (!(strcmp(10, $tipnivpp4))) {echo "SELECTED";} ?>>I&ordm; 
          Medio</option>
          <option value="11" <?php if (!(strcmp(11, $tipnivpp4))) {echo "SELECTED";} ?>>II&ordm; 
          Medio</option>
          <option value="12" <?php if (!(strcmp(12, $tipnivpp4))) {echo "SELECTED";} ?>>III&ordm; 
          Medio</option>
          <option value="13" <?php if (!(strcmp(13, $tipnivpp4))) {echo "SELECTED";} ?>>IV&ordm; 
          Medio</option>
          <option value="14" <?php if (!(strcmp(14, $tipnivpp4))) {echo "SELECTED";} ?>>1&ordm; 
          Ciclo</option>
          <option value="15" <?php if (!(strcmp(15, $tipnivpp4))) {echo "SELECTED";} ?>>2&ordm; 
          Ciclo</option>
        </select></td>
    </tr>
    <tr> 
      <td colspan="5">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
      <td colspan="3"><input name="reg" type="hidden" value="<?php echo $reg ?>"> 
        <input name="ciepp" type="hidden" value="<?php echo $ciepp ?>"></td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
      <td width="7%"> <input name="gra" type="submit" id="gra" value="Continuar"></td>
      <td width="9%"><input name="vol" type="submit" id="vol2" value="Volver"></td>
      <td width="49%">&nbsp;</td>
    </tr>
  </table>

<p>&nbsp;</p></form>