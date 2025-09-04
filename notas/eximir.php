<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function nada(fin) {
 alert(fin)
}

</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Eximisiones de Examen Anual </h2>
<table width="100%"  border="0">
  <tr> 
    <td><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	          $co=1;		
	  	      include('sqlconect.php');
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  
$sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
$result=mysql_db_query($base,$sSQL);
echo '<option value=eximir.php>  Seleccione el curso</option>';
while ($rcur=mysql_fetch_array($result)) {
 	$cu=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
    echo '<option value=eximir.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"].'&prf='.$prf;
        if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";}
		 echo'> '.$rcur["nom_c"].'</option>';
}


?>
          </select></font>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
		  echo '<br><br>';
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
                 echo '<a class="vinculo" href="eximalu.php?cur='.$curs.'&subs='.$calu.'&ct='.$cte.'&cn='.$cnc.'&cl='.$cle.'" >';
                 echo $nomasi; 
                 echo '</a></td>';
                 echo '</tr>';

           }
           echo '</table><span class="acta10" >Haga click sobre el nombre de la Asignatura  a editar </span>';

		} 
	    ?>
        </font></div></td>
  </tr>
  <tr> 
    <td align="center" ></td>
  </tr>
  <tr> 
    <td>&nbsp; </td>
  </tr>
</table>

 
<p>&nbsp; </p>
