<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n Temas de Biblioteca</h2> 
<table width="75%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><form action="bustema.php" method="post">
        <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Edici&oacute;n 
          de registros</strong></font> </div>
        <table  width="511" cellspacing="2" cellpadding="2" border="0">
          <tr> 
            <td width="89" align="right"><div align="left">C&oacute;digo unico 
                :</div></td>
            <td width="66"> <div align="left"> 
                <input name="codtem" type="text" id="codtem" size="2" maxlength="2">
              </div></td>
            <td width="107"> <div align="left"> 
                <input name="Ingresar" type="submit" id="Ingresar" value="Ingresar">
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
        de registro por descripci&oacute;n del Tema</font></strong> </div>
        
      <table width="75%" border="0">
        <tr> 
          <td width="66%" height="26"> 
            <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="bustema.php">Nombre :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From temalibro Order By destem";
$result=mysql_db_query($base,$sSQL);

echo '<select name="codtem">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["codtem"].'>'.$row["destem"].'  ('.$row["codtem"].')';
}
?>
            <div align="right"></div></td>
          <td width="34%"> <div align="center"> 
              <input name="SUBMIT" type="SUBMIT" value="Editar">
            </div></td>
        </tr>
        <tr>
          <td height="26">&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="26"> 
            <table width="51%" border="1">
              <tr>
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          o onMouseOut="this.className='celdasmenulateral';" 
          width="100%" name="tib"><div align="center"><a 
            href="base.htm" class=letraceldasmenulateral id=tdovr>Cerrar</a></div></td>
              </tr>
            </table></td>
          <td>&nbsp;</td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
