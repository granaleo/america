<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function cerrar(){
location.href = "base.htm";
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Subsectores del Establecimiento</h2>
<table width="90%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="buscass.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><font color="#000066">Edici&oacute;n 
          de registros</font></strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right"><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">C&oacute;digo 
                unico :</font></div></td>
            <td width="66"> <div align="left"> <font color="#000066">
                <input name="codsubs" type="text" id="codsubs" size="6" maxlength="6">
                </font></div></td>
            <td width="107"> <div align="left"> <font color="#000066">
                <input name="Ingresar" type="submit" class="marquesina" id="Ingresar" value="Editar">
                </font></div></td>
            <td width="223"></td>
          </tr>
          <tr> </tr>
        </table>
        <div align="right"></div>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><div align="left"> <strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
        <font color="#000066">Subsectores del Establecimiento</font></font></strong> 
      </div>
      <table width="100%" border="0">
        <tr> 
          <td width="66%" height="26"> <font color="#000066">
            <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="buscass.php">Nombre :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From subsectores Order By nomsubs";
$result=mysql_db_query($base,$sSQL);

echo '<select name="codsubs">';

while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["codsubs"].'>'.substr($row["nomsubs"],0,60).' ('.$row["codsubs"].')';
}
?>
            </font>
            <div align="right"></div></td>
          <td width="34%"> <div align="center"> <font color="#000066">&nbsp;&nbsp;
              <input name="SUBMIT" type="SUBMIT" class="marquesina" value="Editar">
              </font></div></td>
        </tr>
        <tr> 
          <td height="26"><div align="center"> </div></td>
          <td>&nbsp;</td>
        </tr>
        <tr> 
          <td height="26" colspan="2"> <div align="center"> <font color="#000066">
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
              </font></div></td>
        </tr>
      </table>
    
      
	    
    
     
      <p><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">Nota: 
        Solo se pueden agregar los subsectores, que estan definidos en los subsectores 
        del MINEDUC. Los nombrs de los subsectores no son modificables.</font></p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
