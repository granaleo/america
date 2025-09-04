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
function cerrar(){
location.href = "base.htm";
}

//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Edici&oacute;n orden de subsectores x Curso</h2>
<table width="100%"  border="0">
  <tr> 
    <td colspan="2"><form name="form1" method="post" action="">
        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
	  	      include('sqlconect.php');
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=alumcurso.php?cte=0&cnc=0&cle=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     
	             echo '<option value=subscurso.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"] ?>
            <?php  if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo "SELECTED";} echo'> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select>
          </div>
      </form></td>
  </tr>
  <tr> 
    <td width="11%">&nbsp;</td>
    <td width="89%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
       </font></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php  
	  if ($cte>0) {
          echo '<form action="grasubcur.php" name="prueba">';
	  
	  	  $sSQL="Select * From cursos WHERE coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
		  $result=mysql_db_query($base,$sSQL);
          $rcur=mysql_fetch_array($result);
          echo '<strong>'; echo $rcur["nom_c"]; $proj=$rcur["prjecu_c"];
	  	  $sqlpro="Select * From profesor WHERE cod_pr='$proj'";
		  $respro=mysql_db_query($base,$sqlpro);
          $regpro=mysql_fetch_array($respro);
		  echo '<br>'.'Prof. Jefe :'.$regpro["appat_pr"].' '.$regpro["apmat_pr"].', '.$regpro["nom_pr"];
          $curs=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
		  
		  $sqlss="SELECT * FROM prueba where codcurp='$curs' ORDER BY nrosubs";
		  $resss=mysql_db_query($base,$sqlss);
          echo '<table width="99%" border="1"  align="center"> <tr> <td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Nombre Subsector '; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Orden';
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'G/D'; 
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo '(%)';
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Prueba<br>Sintesis';
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Minimo<br>de Notas';
          echo '</td><td><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
          echo 'Subsector<br>Semestral';

          echo '</td></tr>';

          $co=1;
          while ($ralu=mysql_fetch_array($resss)) {
                 $corr=$ralu["nrosubs"];
				 $prc=$ralu["porsubs"];
				 $sin=$ralu["prusint"];
				 $sss=$ralu["subseme"];

                 $sbs=$ralu["codsubsp"];
				 $prj=$ralu["codprop"];
				 $min=$ralu["minota"];

		  	     $subs="Select * From subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND codss_sc='$sbs'";
				 $ressubs=mysql_db_query($base,$subs);
				 $rsubs=mysql_fetch_array($ressubs); if ($rsubs["gendif_sc"]==1) $gdi="G"; else $gdi="D";

		  	     $subs="Select * From subsectores WHERE codsubs='$sbs'";
				 $ressubs=mysql_db_query($base,$subs);
				 $rsubs=mysql_fetch_array($ressubs); $nomss=$rsubs["nomsubs"];
				  
				 
		  	     $subs="Select * From subsectores WHERE codsubs='$sss'";
				 $ressubs=mysql_db_query($base,$subs);
				 $rsubs=mysql_fetch_array($ressubs);$nss=$rsubs["nomsubs"];
				 if ($sss=='') $sss=$sbs;
				 
		  	    // $sqlpr="Select * From profesor WHERE cod_pr='$prj'";
				// $respr=mysql_db_query($base,$sqlpr);
				// $rpr=mysql_fetch_array($respr);
	 
                 echo '<tr><td>';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 echo $nomss.'('.$sbs.')';
                 echo '</td>';
                 echo '<td><div align="center">';
                 echo '<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';

				 switch ($co) {
					case 1: echo '<input type=hidden name=codss1 value='.$sbs.'><input name=corre1 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi1 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por1 value ="'.$prc.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin1 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min1 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs1 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 2: echo '<input type=hidden name=codss2 value='.$sbs.'><input name=corre2 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi2 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por2 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin2 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min2 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs2 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 3: echo '<input type=hidden name=codss3 value='.$sbs.'><input name=corre3 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi3 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por3 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin3 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min3 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs3 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 4: echo '<input type=hidden name=codss4 value='.$sbs.'><input name=corre4 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi4 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por4 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin4 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min4 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs4 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 5: echo '<input type=hidden name=codss5 value='.$sbs.'><input name=corre5 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi5 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por5 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin5 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min5 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs5 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 6: echo '<input type=hidden name=codss6 value='.$sbs.'><input name=corre6 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi6 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por6 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin6 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min6 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs6 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 7: echo '<input type=hidden name=codss7 value='.$sbs.'><input name=corre7 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi7 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por7 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin7 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min7 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs7 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 8: echo '<input type=hidden name=codss8 value='.$sbs.'><input name=corre8 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi8 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por8 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin8 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min8 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs8 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 9: echo '<input type=hidden name=codss9 value='.$sbs.'><input name=corre9 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi9 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por9 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin9 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min9 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							
					        echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs9 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 10: echo '<input type=hidden name=codss10 value='.$sbs.'><input name=corre10 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi10 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por10 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin10 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
 					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min10 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs10 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 11: echo '<input type=hidden name=codss11 value='.$sbs.'><input name=corre11 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi11 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por11 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin11 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min11 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs11 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 12: echo '<input type=hidden name=codss12 value='.$sbs.'><input name=corre12 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi12 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por12 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin12 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min12 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs12 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 13: echo '<input type=hidden name=codss13 value='.$sbs.'><input name=corre13 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi13 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por13 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin13 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min13 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
							 echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs13 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 14: echo '<input type=hidden name=codss14 value='.$sbs.'><input name=corre14 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi14 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por14 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin14 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min14 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs14 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 15: echo '<input type=hidden name=codss15 value='.$sbs.'><input name=corre15 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi15 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por15 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin15 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min15 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs15 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 16: echo '<input type=hidden name=codss16 value='.$sbs.'><input name=corre16 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi16 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por16 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin16 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min16 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs16 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 17: echo '<input type=hidden name=codss17 value='.$sbs.'><input name=corre17 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi17 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por17 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin17 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min17 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs17 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 18: echo '<input type=hidden name=codss18 value='.$sbs.'><input name=corre18 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi18 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por18 value ="'.$prc.'" type=text size="8" maxlength="8"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin18 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min18 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs18 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 19: echo '<input type=hidden name=codss19 value='.$sbs.'><input name=corre19 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi19 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por19 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin19 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min19 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
							 echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs19 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 20: echo '<input type=hidden name=codss20 value='.$sbs.'><input name=corre20 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi20 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por20 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin20 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min20 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs20 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 21: echo '<input type=hidden name=codss21 value='.$sbs.'><input name=corre21 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi21 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por21 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin21 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min21 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs21 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 22: echo '<input type=hidden name=codss22 value='.$sbs.'><input name=corre22 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi22 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por22 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin22 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min22 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs22 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 23: echo '<input type=hidden name=codss23 value='.$sbs.'><input name=corre23 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi23 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por23 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin23 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min23 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs23 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 24: echo '<input type=hidden name=codss24 value='.$sbs.'><input name=corre24 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi24 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por24 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin24 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min24 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs24 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 25: echo '<input type=hidden name=codss25 value='.$sbs.'><input name=corre25 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi25 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por25 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin25 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min25 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs25 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 26: echo '<input type=hidden name=codss26 value='.$sbs.'><input name=corre26 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi26 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por26 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin26 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min26 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs26 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 27: echo '<input type=hidden name=codss27 value='.$sbs.'><input name=corre27 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi27 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por27 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin27 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min27 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs27 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 28: echo '<input type=hidden name=codss28 value='.$sbs.'><input name=corre28 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi28 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por28 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin28 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min28 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs28 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 29: echo '<input type=hidden name=codss29 value='.$sbs.'><input name=corre29 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi29 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por29 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin29 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min29 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs29 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 30: echo '<input type=hidden name=codss30 value='.$sbs.'><input name=corre30 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi30 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por30 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin30 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min30 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs30 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 31: echo '<input type=hidden name=codss31 value='.$sbs.'><input name=corre31 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi31 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por31 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin31 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min31 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs31 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 32: echo '<input type=hidden name=codss32 value='.$sbs.'><input name=corre32 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi32 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por32 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin32 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min32 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs32 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 33: echo '<input type=hidden name=codss33 value='.$sbs.'><input name=corre33 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi33 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por33 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin33 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min33 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs33 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 34: echo '<input type=hidden name=codss34 value='.$sbs.'><input name=corre34 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi34 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por34 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin34 value ="'.$sin.'" type=text size="8" maxlength="8"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min34 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 							 
					         echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs34 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
					case 35: echo '<input type=hidden name=codss35 value='.$sbs.'><input name=corre35 value ='.$corr.' type=text size="2" maxlength="2"></td>';
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=gdi35 value ="'.$gdi.'" type=text size="1" maxlength="1"></td>'; 
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=por35 value ="'.$prc.'" type=text size="8" maxlength="8"></td>';
					         echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sin35 value ="'.$sin.'" type=text size="8" maxlength="8"></td>'; 
					        echo '<td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=min35 value ="'.$min.'" type=text size="2" maxlength="2"></td>'; 
							 echo '<td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"><input name=sbs35 value ="'.$sss.'" type=text size="4" maxlength="6">&nbsp;&nbsp;'.$nss.'</td>'; break;
                  }
				  ++$co;
                 echo '</td>';
                 echo '</tr>';

           }
           echo '</table>';
		   echo '<input type="hidden" name="co" value='.$co.'> ';
		   echo '<input type="hidden" name="cte" value='.$cte.'> ';
		   echo '<input type="hidden" name="cnc" value='.$cnc.'> ';
		   echo '<input type="hidden" name="cle" value='.$cle.'> ';
		   echo '<input type="hidden" name="curs" value='.$curs.'> ';
		   echo '<br>';
		   echo '<input type="Submit" class="marquesina" name="grabar" value="Grabar">&nbsp;&nbsp;&nbsp;<input type="button" class="marquesina" name="grabar" value="Salir" Onclick="cerrar()">';
		   echo '</form>';

		} 
	    ?>
        </font></div></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> </div></td>
  </tr>
</table>

 
<p>&nbsp; </p>
