<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
	  	      include('sqlconect.php');

?>


<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
 // dos=document.form1.seme.value
  //alert(dos)
  //un="verexi.php?uno="+uno.options[uno.selectedIndex].value
  //window.open(un,'stratos','resizable=yes, scrollbars=yes,width=700,height=600');
}
function llama(uno, dos, tre, cua ,cin){ //v3.0
valor="?cur="+uno+"&asi="+dos+"&cte="+tre+"&cnc="+cua+"&cle="+cin;
  un="verexi.php"+valor;
  window.open(un,'stratos','resizable=yes, scrollbars=yes,width=700,height=600');
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Eximidos de Examen Anual x Curso</h2>
<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post">
        <div align="center"> 
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
 <?
$sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
$result=mysql_db_query($base,$sSQL);
echo '<option value=0>  Seleccione el curso</option>';
while ($rcur=mysql_fetch_array($result)) {
	$cur=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
	$ssqlss="SELECT DISTINCT subseme  FROM prueba where prusint>0 AND codcurp='$cur'";
	$resub=mysql_db_query($base,$ssqlss);
    $rsub=mysql_fetch_array($resub);
	if ($rsub) {			 
    echo '<option value=exime.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"];
        if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";}
		 echo'> '.$rcur["nom_c"].'</option>';
	}
}


?>
          </select></font>          </div>
      </form></td>
  </tr>
  <tr> 
    <td width="11%">
      <div align="center"></div></td>
    <td width="89%"><?php  
	  if ($cte>0) {
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"];
		  if ($profe==$rcur["prjecu_c"]) echo '<br>Profesor Jefe : '.$nombre;
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  
		  $sqlss="SELECT DISTINCT subseme  FROM prueba where prusint>0 AND codcurp='$curs' ORDER BY nrosubs, codsubsp";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="60%" border="1" cellspacing="0">
		   <tr> <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Descripción del Subsector'; 
          echo '</td></tr>';
          while ($ralu=mysql_fetch_array($resss)) {
                 $calu=$ralu["subseme"];
		  	     $ssub="Select * From subsectores WHERE codsubs='$calu'";
		  		 $resub=mysql_db_query($base,$ssub);
          		 $rsub=mysql_fetch_array($resub);				 
				 $nomasi=$rsub["nomsubs"];
				 $corr=$ralu["nrosubs"];
                 echo '<tr>';
                 echo '<td>';
                 echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">';
                 echo '<a class="vinculo" onclick="llama('."'".$curs."'".', '."'".$calu."'".', '."'".$cte."'".', '."'".$cnc."'".', '."'".$cle."'".')" >';
                 echo $nomasi; 
                 echo '</a></td>';
                 echo '</tr>';

           }
           echo '</table><span class="acta10" >Haga click sobre el nombre de la Asignatura  para imprimir </span>';

		} 
	    ?></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"></div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
