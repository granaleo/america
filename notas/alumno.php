<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
?>
<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>

function cerrar(){
<? if ($cris)  echo 'window.close()';
else echo 'location.href = "base.htm"'; ?>
}
</SCRIPT>

</head>
<?php

include('sqlconect.php');
 $sqlna = "SELECT * FROM nroalumno WHERE cod_na=1"; 
 $rna = mysql_query($sqlna,$conn); 
 $resna=mysql_db_query($base,$sqlna);
 $rowna=mysql_fetch_array($resna);
 $nrocorr=++$rowna["correl_na"]; 

?>
<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Alumnos</h2>
<table width="75%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="buscalu.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Edici&oacute;n 
          de registros</strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right"><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">C&oacute;digo 
                unico :</font></div></td>
            <td width="66"> <div align="left"> 
                <input name="iden_al" type="text" id="iden_al" value="<?php echo $nrocorr ?>" size="8" maxlength="8">
              </div></td>
            <td width="107"> <div align="left"> 
			<input name="cris" type="hidden" value="<? echo $cris ?>">
                <input name="Ingresar" type="submit" class="marquesina" id="Ingresar" value="Editar">
              </div></td>
            <td width="223"><div align="right"><a href="menu2.php"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></a></div></td>
          </tr>
          <tr> 
            
          </tr>
        </table>  <div align="right"></div>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><div align="left">
        <strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Edicion 
          de registro por nombre del Alumno</font></strong>
        </div>
        
      <table width="75%" border="0">
        <tr> 
          <td width="66%" height="26"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
            <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="buscalu.php">Nombre :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From alumnos Order By apell_al, apmat_al, nomb_al ";
$result=mysql_db_query($base,$sSQL);

echo '<select name="iden_al">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["iden_al"].'>'.$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"].'   ('.$row["iden_al"].')';
}
?>
            </font></td>
          <td width="34%"> <div align="center"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> <input name="cris" type="hidden" value="<? echo $cris ?>">
              <input name="SUBMIT" type="SUBMIT" class="marquesina" value="Editar">
              </font></div></td>
        </tr>
        <tr> 
          <td height="26"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
          <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
        </tr>
        <tr> 
          <td height="26" colspan="2"> <div align="center"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
              </font></div></td>
        </tr>
      </table>
    
      
	    
    
     
     
        <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
