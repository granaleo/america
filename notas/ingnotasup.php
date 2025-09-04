<?php session_start();   ?>
<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 
function cerrar(){
location.href = "base.htm";
}

</script> 

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n de Notas x Supervisor</h2>
<table width="64%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><div align="left"> 
        <p><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Edicion 
          del Libro de Notas del</strong></font><strong><font color="#000066" size="3" face="Geneva, Arial, Helvetica, sans-serif"> 
          <?php switch($semestre) { 
        case 1: print ("1er Semestre"); break;
        case 2: print ("2do Semestre");break;
	   }
	   ?>
          </font><font color="#336699" size="3" face="Verdana, Arial, Helvetica, sans-serif"></font></strong> 
        </p>
      </div>
        
      <table width="99%" border="0">
        <tr> 
          <td height="26"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="ingnota.php" NAME="numeronota"> ';

//Creamos la sentencia SQL y la ejecutamos
$sqlpru="Select * From prueba Order By codcurp, nrosubs, codsubsp";
$respru=mysql_db_query($base,$sqlpru);

echo '<select name="codi">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($respru)) {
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
	$sqlasi="Select * From cursos WHERE coden_c='".$tipoe."' AND nrocur_c='".$nmb."' and letcur_c='".$ltr."'";
	$resasi=mysql_db_query($base,$sqlasi);
	$rowasi=mysql_fetch_array($resasi);
   	$nmc=$rowasi["nom_c"];
	$coda=$row['codsubsp'];
	$sqlasi="Select * From subsectores WHERE codsubs='$coda'";
	$resasi=mysql_db_query($base,$sqlasi);
	$rowasi=mysql_fetch_array($resasi);
	$nomasi=$rowasi["nomsubs"];
	echo '<option value='.$row["codcurp"].'.'.$row["codsubsp"].'.'.'>'.$nmc.' ->  '.substr($nomasi,0,35);
}
?>
              </font></div></td>
          <td width="33%"> <div align="center"><strong><font color="#336699" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000066"></font></font></font></font></font> 
              </strong></font></strong> </div></td>
        </tr>
        <tr> 
          <td height="26" colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Numero 
            de Nota : 
            <select name="nro">
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
            </select>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
            <input name="SUBMIT" type="submit" class="marquesina" onClick="cerrar()"  value="Editar">
            </font></td>
        </tr>
        <tr> 
          <td height="26">&nbsp; </td>
          <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
        </tr>
        <tr> 
          <td height="26" colspan="2"><div align="center">
                
              <input name="Submit" type="button" class="marquesina" value="Cerrar">
            </div></td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
