<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script>
function validaclick(){ 
    if (document.form1.si.checked) 
       document.form1.submit() 
    else 
    alert("Debe indicar si desea proceder, de lo contrario presione el boton Cerrar") 
} 
function cerrar(){
location.href = "base.htm";
}
</script>
</head>
<?
include('sqlconect.php');

$sqlpar = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$respar=mysql_db_query($base,$sqlpar);
$rpar=mysql_fetch_array($respar);
$ano=$rpar["ano_par"];

?>

<body>

<h2>&nbsp;&nbsp; Impresi&oacute;n de Edades de Parvulos (Prekinder y Kinder)</h2>
<table width="70%" border="0">
  <tr> 
    <td width="11%" height="212">&nbsp;</td>
    <td width="89%">
      <form action="printedad.php" method="post" name="form1" target="_blank">
        <table width="100%" border="0">
          <tr> 
            <td colspan="2"><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">Fecha 
              de Corte : 
              <select name="dia" id="dia">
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
                <option value="11">11</option>
                <option value="12">12</option>
                <option value="13">13</option>
                <option value="14">14</option>
                <option value="15">15</option>
                <option value="16">16</option>
                <option value="17">17</option>
                <option value="18">18</option>
                <option value="19">19</option>
                <option value="20">20</option>
                <option value="21">21</option>
                <option value="22">22</option>
                <option value="23">23</option>
                <option value="24">24</option>
                <option value="25">25</option>
                <option value="26">26</option>
                <option value="27">27</option>
                <option value="28">28</option>
                <option value="29">29</option>
                <option value="30">30</option>
                <option value="31">31</option>
              </select>
              / 
              <select name="mes" id="mes">
                <option value="01">Enero</option>
                <option value="02">Febrero</option>
                <option value="03">Marzo</option>
                <option value="04">Abril</option>
                <option value="05">Mayo</option>
                <option value="06">Junio</option>
                <option value="07">Julio</option>
                <option value="08">Agosto</option>
                <option value="09">Septiembre</option>
                <option value="10">Octubre</option>
                <option value="11">Noviembre</option>
                <option value="12">Diciembre </option>
              </select>
              / <? echo $ano?>
              <input name="ano" type="hidden" class="acta10" id="ano" value="<? echo $ano ?>">
              </font></td>
          </tr>
          <tr> 
            <td width="16%"><font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
              <input name="si" type="checkbox" class="radio" >
              Si </font></td>
            <td width="84%"> <div align="left"> <font color="#000099" size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                <input name="" type="button" class="marquesina" onClick="validaclick()" value="Imprimir">
                </font></div></td>
          </tr>
          <tr> 
            <td colspan="2"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">(Para 
              proceder debe hacer click en Si)</font></td>
          </tr>
        </table>
      </form>
      <p>&nbsp;</p>
      <table width="75%" border="0">
        <tr> 
          <td height="26"> <div align="center"> 
                
              <input name="Submit" type="button" class="marquesina" onClick="cerrar()" value="Cerrar">
            </div>
            <div align="center"></div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>
</body>

 
