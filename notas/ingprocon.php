<?php session_start();   ?>
<html>
<head>
<title>Ingreso de Notas por Profesores</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script language="JavaScript" type="text/JavaScript">
function cerrar(pto) {
  if (pto==0)    eval("location='base.htm'");
  else window.close();
}
function prueba(crus,uno) {
//alert(crus+' - '+uno)
  eval("location='ingnotapro.php?cris="+crus+"&prs="+uno+"'");
}

</script>
</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n de Promedio de Subsectores con Conceptos</h2>
<table width="99%" border="0">
  <tr> 
    <td width="100%"><div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Edici&oacute;n 
        del Promedio de Subsectores con Conceptos del </font><div align="center">
        <?php 
		echo '<FORM METHOD="POST" ACTION="ingprom.php" NAME="numeronota">';
		  echo '<select  name="seme" id="seme">';
		  echo '<option value="1"'?> <?php if ($semestre==1) echo ' SELECTED '; echo '>1er Semestre</option>';
		  echo '<option value="2"'?> <?php if ($semestre==2) echo ' SELECTED '; echo '>2do Semestre</option>';
		  if ($nrs==3) {
			  echo '<option value="3"'?> <?php if ($semestre==3) echo ' SELECTED '; echo '>3er Semestre</option>';
		  }
		  if ($semestre==2) echo '<option value="4">Promedio Anual</option>';
		  
		  echo '</select>';

		  ?>
        </div> </div>
      <table width="99%" border="0">
        <tr> 
          <td height="26" align="center"> 
<? include('sqlconect.php');include('fecha.php');

	$sqlpru="Select * From prueba Order By codcurp, nrosubs, codsubsp";
	$respru=mysql_db_query($base,$sqlpru);

	echo '<select name="codi">';
	while ($row=mysql_fetch_array($respru))
	{
	    $a=0;
		$q=$w=" ";
		do {
		   $q=substr($row["codcurp"],$a,1);
		   if ($q!="-"){
		      $w.=$q;
		      ++$a;
		   }
		} while ($q!="-");
		$tipoe=$w; $gion=substr($row["codcurp"],$a,1); ++$a;$nmb=substr($row["codcurp"],$a,1); ++$a;
		$ltr=substr($row["codcurp"],$a,1);
	    $codpro=$row['codprop'];
	    $coda=$row['codsubsp'];
		
		$ssql = "SELECT * FROM subscur WHERE codte_sc='$tipoe' AND nrocu_sc='$nmb' AND letcu_sc='$ltr' AND
                                          codss_sc='$coda'"; 
		$sres=mysql_db_query($base,$ssql);
		$rows=mysql_fetch_array($sres);
		$numcon=$rows["numcon_sc"];
		if ($numcon==0) {
			$sqlasi="Select * From cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'";
			$resasi=mysql_db_query($base,$sqlasi);
			$rowasi=mysql_fetch_array($resasi);
		   	$nmc=$rowasi["nom_c"];
		
		   $sqlasi="Select * From subsectores WHERE codsubs='$coda'";
		   $resasi=mysql_db_query($base,$sqlasi);
		   $rowasi=mysql_fetch_array($resasi);
		   $nomasi=$rowasi["nomsubs"];
		   echo '<option value='.$row["codcurp"].'.'.$row["codsubsp"].'.'.'>'.$nmc.' ->  '.substr($nomasi,0,35);
		}
	}
	echo '</select><br>&nbsp;<br>';
	echo '<input name="SUBMIT" type="submit" class="marquesina" value="Editar Prueba Parcial"> ';


?>
            &nbsp;&nbsp;&nbsp; <div align="center"> </div></td>
        </tr>
        <tr> 
          <td height="26"> <div align="right"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
              &nbsp; &nbsp; &nbsp; &nbsp; </div></td>
        </tr>
        <tr> 
          <td height="26"> <div align="center"> </div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
