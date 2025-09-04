<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >

</head>

<body>

<h2>&nbsp;&nbsp; Tipos de Ense&ntilde;anza</h2>
<table width="93%" border="0">
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><div align="left"> 
        <p><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Registro 
          de los Tipos de Ense&ntilde;anza</font></strong> </p>
      </div>
      <table width="77%" border="0">
        <tr> 
          <td height="26"> 
            <?
//Conexion con la base
include('sqlconect.php');


//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From ense Order By cod_e";
$result=mysql_db_query($base,$sSQL);
echo '<select name="select" size="29">';

while ($row=mysql_fetch_array($result))
{
echo '<option>'.$row["cod_e"].'  -->  '.$row["det_e"].'</option>';
}
echo '</select>';

?>
            <div align="right"></div>
            <div align="center"> </div></td>
        </tr>
        <tr> 
          <td height="26">&nbsp; </td>
        </tr>
        <tr> 
          <td height="26"> <table width="34%" border="1" align="center">
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          o onMouseOut="this.className='celdasmenulateral';" 
          width="100%" name="tib"><div align="center"><a 
            href="base.htm" class=letraceldasmenulateral id=tdovr>Cerrar esta 
                    ventana</a> </div></td>
              </tr>
            </table></td>
        </tr>
      </table>
      <p></p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
