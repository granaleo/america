<?
         echo '<table width="94%" class="borde2" align="center" border="0" cellpadding="2" cellspacing="2">';
		 echo '<tr><td  class="letra1" valign="middle">'; 
         echo '&nbsp;DESCRIPCION DEL SUBSECTOR<td  class="letra1" >&nbsp;&nbsp; 1&nbsp;&nbsp;<td  class="letra1">&nbsp;&nbsp; 2&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 3&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 4&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 5&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 6&nbsp;&nbsp;<td class="v">&nbsp;&nbsp; 7&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 8&nbsp;&nbsp;<td class="letra1">&nbsp;&nbsp; 9&nbsp;&nbsp;<td class="v">&nbsp;&nbsp;10&nbsp;&nbsp;<td align="center" class="letra1">Promedio<br>Subsector<td  class="letra1" align="center">Promedio<br>General';
         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu'
     		       ORDER BY  nrosubl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$prf=$cor=0.0; $capo=$paco=0;$capto=0;
		 $aprom=$acorr=$porsub=$prha=$sto=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			if ($rpr["codsubsl"]==170 && substr($rpr["codcurl"],0,3)==110) {
			}else {
			 ++$capto;
		     ++$paco;$nots=$corr=0; $ntprom=0;
			 echo '<tr '; if ($sto==0) { echo ' bgcolor="#F0F0F0"'; $sto=1;} else $sto=0;
			 echo '><td class="letra2">';
			 $prss=$rpr["porsubl"];
			 $sint=$rpr["prusintl"];

			 $cor=$nt=$prf=0;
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
	   	     $ssql="SELECT * FROM subsectores where codsubs='$cdss'";
          	 $ress=mysql_db_query($base,$ssql);$rss=mysql_fetch_array($ress);
			 if ($prss<100) echo '&nbsp;&nbsp;&nbsp;&nbsp;*&nbsp;';
			 echo  '&nbsp;&nbsp;'.$rss["nomsubs"];
			 if ($habil==1) {
				 echo '<td class="letra2" colspan="11">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E&nbsp;&nbsp;&nbsp;x&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;m&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;d&nbsp;&nbsp;&nbsp;o&nbsp;&nbsp;&nbsp;(&nbsp;&nbsp;&nbsp;a&nbsp;&nbsp;&nbsp;)';			
				 $nt=$prf=0;
			 } else {
				for ($ica=1;$ica<11;$ica++) {
					 echo '<td class="letra2" '; 
	 				 $PRsql = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$cdss'"; 
					 $srPR=mysql_db_query($base,$PRsql);
					 $rPR=mysql_fetch_array($srPR);
 			  		 switch($seme) { 
       	 			   case 1: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp1"]; break 2;
							 	case 2:  $fpru=$rPR["fecp2"]; break 2;
							 	case 3:  $fpru=$rPR["fecp3"]; break 2;
							 	case 4:  $fpru=$rPR["fecp4"]; break 2;
							 	case 5:  $fpru=$rPR["fecp5"]; break 2;
							 	case 6:  $fpru=$rPR["fecp6"]; break 2;
							 	case 7:  $fpru=$rPR["fecp7"]; break 2;
							 	case 8:  $fpru=$rPR["fecp8"]; break 2;
							 	case 9:  $fpru=$rPR["fecp9"]; break 2;
							 	case 10: $fpru=$rPR["fecp0"]; break 2;
							 }
       	 			   case 2: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp21"]; break 2;
							 	case 2:  $fpru=$rPR["fecp22"]; break 2;
							 	case 3:  $fpru=$rPR["fecp23"]; break 2;
							 	case 4:  $fpru=$rPR["fecp24"]; break 2;
							 	case 5:  $fpru=$rPR["fecp25"]; break 2;
							 	case 6:  $fpru=$rPR["fecp26"]; break 2;
							 	case 7:  $fpru=$rPR["fecp27"]; break 2;
							 	case 8:  $fpru=$rPR["fecp28"]; break 2;
							 	case 9:  $fpru=$rPR["fecp29"]; break 2;
							 	case 10: $fpru=$rPR["fecp20"]; break 2;
							 }
       	 			   case 3: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp31"]; break 2;
							 	case 2:  $fpru=$rPR["fecp32"]; break 2;
							 	case 3:  $fpru=$rPR["fecp33"]; break 2;
							 	case 4:  $fpru=$rPR["fecp34"]; break 2;
							 	case 5:  $fpru=$rPR["fecp35"]; break 2;
							 	case 6:  $fpru=$rPR["fecp36"]; break 2;
							 	case 7:  $fpru=$rPR["fecp37"]; break 2;
							 	case 8:  $fpru=$rPR["fecp38"]; break 2;
							 	case 9:  $fpru=$rPR["fecp39"]; break 2;
							 	case 10: $fpru=$rPR["fecp30"]; break 2;
							 }
	    			 }
					 if ($fpru<=$finf && substr($fpru,0,4)!=0) echo ' bgcolor="#CCCCCC"  ';
					 echo 'align="center">';		//echo $fpru.'-'.$finf;
					 $nota1=vernota($rpr,$ica,$seme,$numcon);
					 if ($nota1>0) { $ntprom+=$nota1; ++$corr;}
					 if ($numcon==1) { if ($nota1>0) echo $nota1; else echo '&nbsp;';}			                   
		  		     else {  if ($nota1>0) echo concepto($nota1);else echo '&nbsp;'; } 
				}
			     
				echo '<td class="letra2" align="center">';
					 if ($corr>0) { 
						$nt=round ($ntprom/$corr,1);
						$nt=sprintf("%1.1f", $nt);
					    if ($numcon==1) { 
					 	 		 echo $nt;
						} else {
						     echo concepto($nt);
						}
					 } else { echo '&nbsp;';}
				echo '<td class="letra2" align="center">';
				//echo $nt.'/'.$numcon.'/'.$prss;
			    if ($numcon==1) { 
						if ($prss==100) { if ($nt>0) echo $prf=$nt; else echo '&nbsp;';
						} else {
							$aprom+=$ntprom;
							$acorr+=$corr;
							$porsub +=$prss; 
							$prha+=$pps;
			   				if ($porsub> 95) {
								$porsub=0;
							    echo '&nbsp;';
								echo '<tr'; if ($sto==0) { echo ' bgcolor="#F0F0F0"'; $sto=1;} else $sto=0;
								echo '><td class="letra2" colspan="12"> &nbsp;&nbsp;<strong>SECTOR - </strong>';
								$sbs_a=$rpr["subsemel"];
	   	     					$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs_a'";
          	 					$ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
								echo $rsbs["nomsubs"];
								echo '<td><div align="center" class="letra2" >';		
								if ($acorr>0) {
									$prf=round($aprom/$acorr,1);
									//echo '('.$aprom.'-'.$acorr.')';
								    echo $prf=sprintf("%1.1f",$prf); $aprom=$acorr=$porsub=$prha=0;
								} else echo '&nbsp;';
							} else { echo '&nbsp;';}
							
						}	
						if ($prf>0) {
						    if ($infpro==1) {								  	
						 	  $gprm+=$prf; ++$gcor;	
						    }
						} 
				 } elseif ($nt>0 && $numcon==0){ echo concepto($nt);
				   		  } else { echo '&nbsp;';}



			}
		 }}
		 echo '<tr><td colspan="12" class="letra2" ><div align="right" >Promedio General del Trimestre&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		 echo '<td class="letra2" ><div align="center" >';

		 if ($gcor>0) {
		 	echo sprintf("%1.1f", round($gprm/$gcor,1)); /*echo '-'.$gprm.'-'.$gcor;*/ }else{ echo '&nbsp;';
		 }
		 echo '</table>';
		 echo '<table width="90%" align="center" border="0" cellspacing="4" cellpadding="0">';
		 echo '<tr><td width="10%" class="Est3">&nbsp;<td class="Est3"><img src="1.gif" width="15" height="15" /><td class="Est3" width="35%"> 1ª Informativa '.cambia_normal($finf).'
					 <td class="Est3"><img src="2.gif" width="15" height="15" />
		 		   <td  class="Est3" width="70%"> 2ª Informativa Trimestral';
		 echo '</table>';



?>
