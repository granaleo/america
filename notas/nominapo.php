<?
$fh=date("Y").'-'.date("m").'-'.date("d");

echo '<table width="98%" border="0"  align="center" cellpadding="2" class="borde2" cellspacing="0">
      <tr><td class="letra1" width="50%">';
echo 'Descripción del Subsector<td class="letra1"align="center" >&nbsp; 1&nbsp;<td class="letra1"align="center">&nbsp; 2&nbsp;<td align="center" class="letra1">&nbsp; 3&nbsp;<td class="letra1" align="center">&nbsp; 4&nbsp;<td class="letra1" align="center">&nbsp; 5&nbsp;<td class="letra1" align="center">&nbsp; 6&nbsp;<td class="letra1" align="center">&nbsp; 7&nbsp;<td class="letra1" align="center">&nbsp; 8&nbsp;<td class="letra1" align="center">&nbsp; 9&nbsp;<td class="letra1"  align="center">&nbsp;10&nbsp;<td  class="letra1"align="center">Promedio<br>Subsector';

         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu'
     		       ORDER BY  nrosubl, codsubsl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$cor=0.0; $paco=0;
		 $sto=0;
		 while ($rpr=mysql_fetch_array($resl)) {

		     ++$paco;
			 echo '<tr '; if ($sto==0) { echo ' bgcolor="#F0F0F0"'; $sto=1;} else $sto=0;
			 echo '><td class="letra2">';
			 
			 $prss=$rpr["porsubl"];
			 $cor=0;
   			 $cdss=$rpr["codsubsl"];
	 		 $ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cgr' AND letcu_sc='$cle' AND
                                          codss_sc='$cdss'"; 
			 $sres=mysql_db_query($base,$ssql);
			 $rows=mysql_fetch_array($sres);
			 $numcon=$rows["numcon_sc"];
			 $infpro=$rows["infpro_sc"];
			 
		 	 $sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$cdss'";
  			 $resexi=mysql_db_query($base,$sqexi);
			 $rexi=mysql_fetch_array($resexi);
			 if ($rexi){ $habil=1;
			 } else { $habil=0; }
			 
			 $sqlprueba = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$cdss'"; 
			 $respru=mysql_db_query($base,$sqlprueba);
			 $rpru=mysql_fetch_array($respru);
			 $cp=$rpru["codprop"];

			 $sqlpro = "SELECT * FROM profesor WHERE cod_pr='$cp'"; 
			 $respo=mysql_db_query($base,$sqlpro);
			 $rpo=mysql_fetch_array($respo);
			 $np=$rpo["appat_pr"].' '.$rpo["apmat_pr"].', '.$rpo["nom_pr"];
			 
	   	     $ssql="SELECT * FROM subsectores where codsubs='$cdss'";
          	 $ress=mysql_db_query($base,$ssql);$rss=mysql_fetch_array($ress);
			 echo  substr($rss["nomsubs"],0,35);
			 if ($habil==1) {
				 echo '<td class="letra2" colspan="11">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E&nbsp;&nbsp;&nbsp;x&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;m&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;d&nbsp;&nbsp;&nbsp;o&nbsp;&nbsp;&nbsp;(&nbsp;&nbsp;&nbsp;a&nbsp;&nbsp;&nbsp;)';			
			 } else {
			 	 $nt=$cor=0;
				 for ($i=1;$i<11;++$i) {
					 switch ($seme) {
					 	case 1: switch($i) {
									case 1: $cierre=$rpru["ind1"]; $fpr=$rpru["fecp1"]; $des=$rpru["des11"]; break 2;
									case 2: $cierre=$rpru["ind2"]; $fpr=$rpru["fecp2"]; $des=$rpru["des12"]; break 2;
									case 3: $cierre=$rpru["ind3"]; $fpr=$rpru["fecp3"]; $des=$rpru["des13"]; break 2;
									case 4: $cierre=$rpru["ind4"]; $fpr=$rpru["fecp4"]; $des=$rpru["des14"]; break 2;
									case 5: $cierre=$rpru["ind5"]; $fpr=$rpru["fecp5"]; $des=$rpru["des15"]; break 2;
									case 6: $cierre=$rpru["ind6"]; $fpr=$rpru["fecp6"]; $des=$rpru["des16"]; break 2;
									case 7: $cierre=$rpru["ind7"]; $fpr=$rpru["fecp7"]; $des=$rpru["des17"]; break 2;
									case 8: $cierre=$rpru["ind8"]; $fpr=$rpru["fecp8"]; $des=$rpru["des18"]; break 2;
									case 9: $cierre=$rpru["ind9"]; $fpr=$rpru["fecp9"]; $des=$rpru["des19"]; break 2;
									case 0: $cierre=$rpru["ind0"]; $fpr=$rpru["fecp0"]; $des=$rpru["des10"]; break 2;
								}
					 	case 2: switch($i) {
									case 1: $cierre=$rpru["ind21"]; $fpr=$rpru["fecp21"]; $des=$rpru["des21"]; break 2;
									case 2: $cierre=$rpru["ind22"]; $fpr=$rpru["fecp22"]; $des=$rpru["des22"]; break 2;
									case 3: $cierre=$rpru["ind23"]; $fpr=$rpru["fecp23"]; $des=$rpru["des23"]; break 2;
									case 4: $cierre=$rpru["ind24"]; $fpr=$rpru["fecp24"]; $des=$rpru["des24"]; break 2;
									case 5: $cierre=$rpru["ind25"]; $fpr=$rpru["fecp25"]; $des=$rpru["des25"]; break 2;
									case 6: $cierre=$rpru["ind26"]; $fpr=$rpru["fecp26"]; $des=$rpru["des26"]; break 2;
									case 7: $cierre=$rpru["ind27"]; $fpr=$rpru["fecp27"]; $des=$rpru["des27"]; break 2;
									case 8: $cierre=$rpru["ind28"]; $fpr=$rpru["fecp28"]; $des=$rpru["des28"]; break 2;
									case 9: $cierre=$rpru["ind29"]; $fpr=$rpru["fecp29"]; $des=$rpru["des29"]; break 2;
									case 0: $cierre=$rpru["ind20"]; $fpr=$rpru["fecp20"]; $des=$rpru["des20"]; break 2;
								}
					 	case 3: switch($i) {
									case 1: $cierre=$rpru["ind31"]; $fpr=$rpru["fecp31"]; $des=$rpru["des31"]; break 2;
									case 2: $cierre=$rpru["ind32"]; $fpr=$rpru["fecp32"]; $des=$rpru["des32"]; break 2;
									case 3: $cierre=$rpru["ind33"]; $fpr=$rpru["fecp33"]; $des=$rpru["des33"]; break 2;
									case 4: $cierre=$rpru["ind34"]; $fpr=$rpru["fecp34"]; $des=$rpru["des34"]; break 2;
									case 5: $cierre=$rpru["ind35"]; $fpr=$rpru["fecp35"]; $des=$rpru["des35"]; break 2;
									case 6: $cierre=$rpru["ind36"]; $fpr=$rpru["fecp36"]; $des=$rpru["des36"]; break 2;
									case 7: $cierre=$rpru["ind37"]; $fpr=$rpru["fecp37"]; $des=$rpru["des37"]; break 2;
									case 8: $cierre=$rpru["ind38"]; $fpr=$rpru["fecp38"]; $des=$rpru["des38"]; break 2;
									case 9: $cierre=$rpru["ind39"]; $fpr=$rpru["fecp39"]; $des=$rpru["des39"]; break 2;
									case 0: $cierre=$rpru["ind30"]; $fpr=$rpru["fecp30"]; $des=$rpru["des30"]; break 2;
								}
					 }
					 $cnt=0;
					 if ($cierre) {		 
						 $cnt=1; $fep=0;	
						 $sqlcierre = "SELECT * FROM pruecierre WHERE curso='$codcur' AND subs='$cdss' AND nmro='$i'"; 
						 $rescie=mysql_db_query($base,$sqlcierre);
						 $rcie=mysql_fetch_array($rescie);
						 if ($rcie) { 
						 	$fdd=cambia_normal(substr($rcie["fecha"],0,10));
						 	$fep=sumadia($fdd,2);   
						 	$fep=str_replace("-","/",$fep);
							$fep=cambia_mysql($fep); 
						    if ($fh>=$fep) $cnt=1; else $cnt=0;
					     }
					 }	
					 echo '<td  class="letra2" ';
					 if ($cnt==1) 
					    echo 'onMouseOver="setLyr(this,'.$i.$codalu.$cdss.')" OnMouseOut="outer(this,'.$i.$codalu.$cdss.')"';
					 echo '><div style="cursor: pointer;" align="center" >';
					 if ($cnt==1) {
						 $nota1=vernota($rpr,$i,$seme,$numcon); 
						 if ($numcon==1) { 
						 	if ($nota1>0) { 
								echo $nota1; 
								if ($infpro==1) { $nt+=$nota1; ++$cor; }
							}  else{ echo '&nbsp;';}
						 } else {echo $nota1; } 
					 } else echo '&nbsp;'; 														   
if ($cnt==1) {
	echo '<div id="'.$i.$codalu.$cdss.'" class="testlayer" style="DISPLAY: none; ">
		  <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td colspan="2" align="left">&nbsp;&nbsp;<strong>'.substr($rss["nomsubs"],0,35).'</strong></td>
  </tr>
  <tr>
    <td colspan="2"align="left">&nbsp;&nbsp;'.$np.'</td>
  </tr>
  <tr>
    <td colspan="2"align="left">&nbsp;&nbsp;Realizada : '.cambia_normal($fpr).' &nbsp;&nbsp;&nbsp; Entregada : '.cambia_normal($fep).'</td>
  </tr>
  <tr>
    <td colspan="2"align="left">&nbsp;&nbsp;Det. : '.$des.'</td>
  </tr>
</table>

		  </div>
';
}	
					 echo '</td>';
				 
				 }
				 echo '<td class="letra2"><div align="center" >';
				 if ($cor>0) { 
				 	$rpm=sprintf("%1.1f", round($nt/$cor,1));
					echo $rpm;
				 }else{ $rpm=0;echo '&nbsp;';}
				 /*echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
	             if ($numcon==1) {
				 	if ($prss==100) { 
				 	 	if($rpm>0 && is_numeric($rpm)) { echo $sprm=$rpm; $gprm+=$sprm; ++$gcor; 
						} else{
						   echo '&nbsp;';}						   					
					} else {
						$porsub +=$prss; $prha+=(($rpm*$prss)/100);
			   			if ($porsub>= 99) { echo sprintf("%1.1f", $prha); $gprm+=$prha; ++$gcor;$porsub=$prha=0;} else echo '&nbsp;';
				 	}
				 }*/
			}
		 }
		 echo '</table><br>';
?>