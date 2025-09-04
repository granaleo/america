<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
function fechacom(fecha){ 
   nrovalido="1" 
   if (fecha == "" ) 
      nrovalido="" 
   else{ 
        dia =" "
		for (i=0; i<2; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
  		  dia+=uno
		}
		++i	
		if (dia<1 || dia> 31) nrovalido="" 
		mes=" "
		for (i=3; i<5; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
 		  mes+=uno
		}	
		++i	
		if (mes<1 || mes>12) nrovalido="" 
		ano=" "
		for (i=6; i<10; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
		  ano+=uno
		}	
		if (ano<2003 || ano> 2006) nrovalido="" 
		
   } 
   return (nrovalido)
} 

function verfecha(){
   nrovalido=fechacom(document.noti.fecn.value)
   if (!nrovalido){ 
         alert ("La fecha es de formato dd/mm/aaaa") 
         document.noti.fecn.select() 
         document.noti.fecn.focus()    
   } 
   if (nrovalido==1)   document.noti.submit() 
}

function cerrar(){
location.href = "base.htm";
}
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp;Noticias/Eventos para el portal de Apoderador/Profesores</h2>
<table width="95%" border="0"> 
  <tr> 
    <td colspan="2">
        <table  width="100%" height="49" border="0" cellpadding="2" cellspacing="2">
          <tr> <form name="noti" action="busnoti.php" method="post">
            <td class="letra4">Crear un nueva Noticia :<br> 
              &nbsp;&nbsp;<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;           
                <input name="Ingresar" type="submit" class="marquesina" id="Ingresar2"  value="Haga click aqui para crear una Noticia/Evento">
            </td>
          </form></tr>
          <tr>
            <td class="letra4"><br>
&nbsp;<br>
              <br>
              Editar registros :<br>
              <?
//Conexion con la base
include('sqlconect.php');

echo '<FORM METHOD="POST" ACTION="busnoti.php">Titulo  :';

//Creamos la sentencia SQL y la ejecutamos
$sSQL="Select * From noticias Order By corr DESC";
$result=mysql_db_query($base,$sSQL);

echo '<select name="corr">';

//Generamos el menu desplegable
while ($row=mysql_fetch_array($result))
{
echo '<option value='.$row["corr"].'>'.$row["tit"];
}
echo '</select>';
?>
              <input name="SUBMIT" type="SUBMIT" class="marquesina" value="Editar">
            </td>
          </tr>
        </table>
        <div align="right"></div>
    </td>
  </tr>
  <tr>
    <td width="11%" height="83">&nbsp;</td>
    <td width="89%"><div align="left"> </div>
        
      <table width="75%" border="0">
        <tr> 
          <td height="26"> <div align="center">
                
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
            </div></td>
        </tr>
      </table>
    
      
	    
    
     
      <p>&nbsp;</p></td>
  </tr>
</table>

 
<p>&nbsp; </p>
