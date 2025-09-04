<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>

function cerrar(){
location.href = "base.htm";
}
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Planes y Programas</h2>
<table width="75%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="buscapp.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Edici&oacute;n 
          de registros</strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right"><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">C&oacute;digo 
                unico :</font></div></td>
            <td width="66"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
                <input name="codplapro" type="text" id="codplapro" size="8" maxlength="8">
                </font></div></td>
            <td width="107"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
                <input name="Ingresar" type="submit" class="marquesina" id="Ingresar" value="Editar">
                </font></div></td>
            <td width="223"><div align="right"><a href="menu2.php"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="1"><font size="2"><font color="#000066"></font></font></font></font></font></a></div></td>
          </tr>
          <tr> </tr>
        </table>
        <div align="right"></div>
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

echo '<FORM METHOD="POST" ACTION="buscapp.php">Nombre :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From planprog Order By codplapro ";
$result=mysql_db_query($base,$sSQL);

echo '<select name="codplapro">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
if($row["cierrepp"]==1) $ciepp="(*)";
else $ciepp=" ";
echo '<option value='.$row["codplapro"].'>'.$row["decplapro"].' del '.$row["fecplapro"].'  --> '.$row["detpp"].' '.$ciepp;
}
?>
            </font></td>
          <td width="34%"> <div align="center"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
              <input name="SUBMIT" type="SUBMIT" class="marquesina" value="Editar">
              </font></div></td>
        </tr>
        <tr> 
          <td height="26"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
          <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
        </tr>
        <tr> 
          <td height="26" colspan="2"> 
              <div align="center">
                
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
              </div>
            <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
