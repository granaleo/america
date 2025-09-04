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

$uno=$sel1;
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

$sqlalu = "SELECT * FROM alumnos where codcur_al='$sel1' Order by nrolis_al"; 
$respr=mysql_db_query($base,$sqlalu); 
while ($row=mysql_fetch_array($respr)) {
$apell_al=$row["apell_al"]; 
$apmat_al=$row["apmat_al"]; 
$nomb_al=$row["nomb_al"]; 
$rut_al=$row["rut_al"];
$extran_al=$row["extran_al"];
$sexo_al=$row["sexo_al"];
$matr_al=$row["matr_al"];
$origen_al=$row["origen_al"];
$fecnac_al=$row["fecnac_al"];
$dire_al=$row["dire_al"];
$codcur_al=$row["codcur_al"];
$com_al=$row["com_al"];
$fono_al=$row["fono_al"];
$sector_al=$row["sector_al"];
$diraca_al=$row["diraca_al"];
$comaca_al=$row["comaca_al"];
$fonaca_al=$row["fonaca_al"];
$secaca_al=$row["secaca_al"];
$rutpad_al=$row["rutpad_al"];
$nompad_al=$row["nompad_al"];
$ocupad_al=$row["ocupad_al"];
$prepad_al=$row["prepad_al"];
$escpad_al=$row["escpad_al"];
$rutmad_al=$row["rutmad_al"];
$nommad_al=$row["nommad_al"];
$ocumad_al=$row["ocumad_al"];
$premad_al=$row["premad_al"];
$escmad_al=$row["escmad_al"];
$rutapo_al=$row["rutapo_al"];
$nomapo_al=$row["nomapo_al"];
$ocuapo_al=$row["ocuapo_al"];
$parapo_al=$row["parapo_al"];
$mailapo_al=$row["mailapo_al"];
$rutdep_al=$row["rutdep_al"];
$nomdep_al=$row["nomdep_al"];
$ingdep_al=$row["ingdep_al"];
$cas2_al=$row["cas2_al"];
$beca1_al=$row["beca1_al"];
$beca2_al=$row["beca2_al"];
$origindi_al=$row["origindi_al"];
$becajuna_al=$row["becajuna_al"];
$chisoli_al=$row["chisoli_al"];
$alurepite_al=$row["alurepite_al"];
$aluemba_al=$row["aluemba_al"];
$fecing_al=$row["fecing_al"];
$fecret_al=$row["fecret_al"];
$mailalu=$row["mailalu"];

	$fr=$row["fecret_al"];
	if (substr($fr,5,2)==0) { 
	echo '<table width="100%" border="1">';
    echo '<tr><td height="21" colspan="2"> <p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          o ID: </font></p></td>';
    echo '<td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rut_al" type="text" value="'.$rut_al.'" size="16" maxlength="15">
        </font></td>
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="extranjero" type="checkbox" class="radio" id="extranjero"'; if (!(strcmp($extran_al,1))) {echo "checked";}
	echo'>(extranjero)<strong> </strong></font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombres 
          : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomb_al" type="text" size="27" maxlength="25" value="'.$nomb_al.'">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellido 
          Paterno: </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apell_al" type="text" size="27" maxlength="25" value="'.$apell_al.'">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellido
          Materno: </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apmat_al" type="text" id="apmat_al" value="'.$apmat_al.'" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sexo 
          : </font></div></td>
      <td colspan="3"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
	   if ($sexo_al=="M") echo 'Masculino';
	   else echo 'Femenino';
	  echo '</font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nro.matricula 
          : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="matr_al" type="text" size="8" maxlength="8" value="'.$matr_al.'">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Origen 
          del Alumno : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="origen_al" type="text" size="35" maxlength="30" value="'.$origen_al.'">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Nacimiento : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecnac_al" type="text" size="10" maxlength="10" value="'.cambia_normal($fecnac_al).'">
        (dd/mm/aaaa) </font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Curso 
          :</font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> ';
          
          echo $nmc;
	echo '</font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          Alumno :</font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailalu" type="text" id="mailalu" value="'.$mailalu.'" size="45" maxlength="45">
        </font> </td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Direcci&oacute;n 
          Familiar</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Direccion 
          Acad&eacute;mica</strong></font></div></td>
    </tr>
    <tr> 
      <td width="10%"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Direcci&oacute;n 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="dire_al" type="text" value="'.$dire_al.'" size="36" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Direcci&oacute;n 
          : </font></div></td>
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="diraca_al" type="text" id="diraca_al" value="'.$diraca_al.'" size="37" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Comuna 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> ';
          
        $SQLcom="Select * From comunas Where recod='$com_al'";
        $rescom=mysql_db_query($base,$SQLcom);
        $rowcom=mysql_fetch_array($rescom);
          echo $rowcom["regcomc"];
	echo '</font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Comuna 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
	  
        $SQLcom="Select * From comunas Where recod='$comaca_al'";
        $rescom=mysql_db_query($base,$SQLcom);
        $rowcom=mysql_fetch_array($rescom);
          echo $rowcom["regcomc"];
     echo '</font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fono 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fono_al" type="text" id="fono_al" value="'.$fono_al.'" size="13" maxlength="12">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fono 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fonaca_al" type="text" id="fonaca_al" value="'.$fonaca_al.'" size="13" maxlength="12">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sector 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="sector_al" type="text" id="sector_al" value="'.$sector_al.'" size="17" maxlength="15">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sector 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="secaca_al" type="text" id="secaca_al" value="'.$secaca_al.'" size="17" maxlength="15">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Padre</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          de la Madre</strong></font></div></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutpad_al" type="text" id="rutpad_al" value="'.$rutpad_al.'" size="12" maxlength="10">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutmad_al" type="text" id="rutmad_al" value="'.$rutmad_al.'" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nompad_al" type="text" id="nompad_al" value="'.$nompad_al.'" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nommad_al" type="text" id="nommad_al" value="'.$nommad_al.'" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocupad_al" type="text" id="ocupad_al" value="'.$ocupad_al.'" size="30" maxlength="30">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocumad_al" type="text" id="ocumad_al" value="'.$ocumad_al.'" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Previsi&oacute;n:</font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="prepad_al" type="text" id="prepad_al" value="'.$prepad_al.'" size="15" maxlength="15">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Previsi&oacute;n:</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="premad_al" type="text" id="premad_al" value="'.$premad_al.'" size="15" maxlength="15">
        </font></td>
    </tr>
    <tr> 
      <td><p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Escolaridad 
          : </font></p></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="escpad_al" type="text" id="escpad_al" value="'.$escpad_al.'" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Escolaridad</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="escmad_al" type="text" id="escmad_al" value="'.$escmad_al.'" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Apoderado</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Apoderado Suplente</strong></font></div></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutapo_al" type="text" id="rutapo_al"  value="'.$rutapo_al.'" size="12" maxlength="10">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutdep_al" type="text" id="rutdep_al" value="'.$rutdep_al.'" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomapo_al" type="text" id="nomapo_al" value="'.$nomapo_al.'" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomdep_al" type="text" id="nomdep_al" value="'.$nomdep_al.'" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocuapo_al" type="text" id="ocuapo_al" value="'.$ocuapo_al.'" size="30" maxlength="30">
        </font></td>
      <td><div align="right"><font color="#000099" face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          :</font></font></font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocuapo_al2" type="text" id="ocuapo_al2" value="'.$ocuapo_al.'" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Parentesco 
          :</font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="parapo_al" type="text" id="parapo_al" value="'.$parapo_al.'" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          Parentesco ::</font></div></td>
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="parapo_al2" type="text" id="parapo_al2" value="'.$parapo_al.'" size="35" maxlength="35">
        <strong> </strong></font></td>
    </tr>
    <tr> 
      <td><p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          :</font></p></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailapo_al" type="text" id="mailapo_al" value="'.$mailapo_al.'" size="35" maxlength="40">
        </font></td>
      <td><div align="right"><font color="#000099" face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          :</font></font></font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="mailapo_al2" type="text" id="mailapo_al2" value="'.$mailapo_al.'" size="35" maxlength="40">
        &nbsp; </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000066"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font></font></font></font></font></font> 
        </div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000066"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font></font></font></font></font></font> 
        </div></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="origindi" type="checkbox" class="radio" id="origindi" value="checkbox"'; if (!(strcmp($origindi_al,1))) {echo "checked";} echo '>
        Orig&eacute;n Indigena<strong> 
        </strong></font></td>
      <td> <div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"></font></font></font> 
        </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="becajuna" type="checkbox" class="radio" id="becajuna" value="checkbox"'; if (!(strcmp($becajuna_al,1))) {echo "checked";}  echo'>
        Beca Alimenticia JUNAEB<strong> 
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ingreso 
          ($) </font> </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ingdep_al" type="text" id="ingdep_al2" value="'.$ingdep_al.'" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="chisoli" type="checkbox" class="radio" id="chisoli" value="checkbox"';if (!(strcmp($chisoli_al,1))) {echo "checked";} echo '>
        Beneficio Chile Solidario<strong> 
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Becas 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="beca1_al" type="text" id="beca1_al3" value="'.$beca1_al.'" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="alurepite" type="checkbox" class="radio" id="alurepite" value="checkbox"';if (!(strcmp($alurepite_al,1))) {echo "checked";} echo '>
        Alumno(a) Repitente<strong> 
        </strong></font></td>
      <td> <div align="right"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font> 
        </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="beca2_al" type="text" id="beca2_al3" value="'.$beca2_al.'" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="aluemba" type="checkbox" class="radio" id="aluemba" value="checkbox"'; if (!(strcmp($aluemba_al,1))) {echo "checked";} echo '>
        Alumna Embarazada<strong> 
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Ingreso :</font> </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecing_al" type="text" id="fecing_al4" value="'.cambia_normal($fecing_al).'" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="cas2" type="checkbox" class="radio" value="checkbox"'; if (!(strcmp($cas2_al,1))) {echo "checked";} echo '>
        Ficha Cas II <strong> 
        </strong></font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Retiro :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecret_al" type="text" id="fecret_al3" value="'.cambia_normal($fecret_al).'" size="10" maxlength="10">
        </font></td>
    </tr>
  </table>';	}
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