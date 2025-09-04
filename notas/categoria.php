<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<body>

<h2>&nbsp;&nbsp;Edici&oacute;n de Categorias de Biblioteca</h2>
<table width="75%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="buscate.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Creaciónde registros</strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right">&nbsp;</td>
            <td width="66"> <input name="Ingresar" type="submit" id="Ingresar" value="Crear un Nuevo Contenido"></td>
            <td width="107"> <div align="left"> 
              </div></td>
            <td width="223"></td>
          </tr>
          <tr> 
            
          </tr>
        </table>  <div align="right"></div>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><div align="left"> <strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Edicion 
        de registro por descripci&oacute;n de la Categoria</font></strong> </div>
        
      <table width="75%" border="0">
        <tr> 
          <td width="66%" height="26" class="letra4"> 
            <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="buscate.php">Descripción : ';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From catelibro Order By decat";
$result=mysql_db_query($base,$sSQL);

echo '<select name="codcat">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["codcat"].'>'.$row["decat"].'  ('.$row["codcat"].')';
}
?>
          <div align="right"></div></td>
          <td width="34%" class="letra4"> <div align="center"> 
              <input name="SUBMIT" type="SUBMIT" value="Editar">
          </div></td>
        </tr>
        <tr>
          <td height="26" class="letra4">&nbsp;</td>
          <td class="letra4">&nbsp;</td>
        </tr>
        <tr>
          <td height="26" class="letra4"> 
            <table width="51%" border="1">
              <tr>
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          o onMouseOut="this.className='celdasmenulateral';" 
          width="100%" name="tib"><div align="center"><a 
            href="base.htm" class=letraceldasmenulateral id=tdovr>Cerrar</a></div></td>
              </tr>
          </table></td>
          <td class="letra4">&nbsp;</td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
