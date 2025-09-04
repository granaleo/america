<?php
include('sqlconect.php');
$usu = $usuario; 
$pas = $contrasena;
$ssql = "SELECT * FROM usuarios WHERE iden='$usu' and pasw='$pas'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nombre=$row["nomb"];
$tipon=$row["tipo"];
$profe=$row["codpro"];
$rutusu=$row["rutusu"];
$mailaca=$row["mailaca"];
$bloqueo=$row["bloqueo"];
$solo=0;
if ($rs) {
	if ($bloqueo ==1) {
	    if ($tipon!=1) { $solo=1;	
		}
	}
}   
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$rsin = mysql_query($sqlin,$conn); 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin);
$nrs=$rowin["nrosem1"];
$semestre=$rowin["seme1"];
 if (mysql_num_rows($rs)!=0 && $solo==0){ 
 	 $fech=time();
 	 $fecr=date("Y").'-'.date("m").'-'.date("d").' '.date("H").':'.date("i").':'.date("s");
 	 $ff=date("Y").'-'.date("m").'-'.date("d");
	 $ip=$_SERVER['REMOTE_ADDR']; 
     $sql = "INSERT INTO usutrafo (usu, tipo, nom, ip, fecha, fecreal, crac, fecact) ";
  	 $sql .= "VALUES ('$usu','$tipon', '$nombre', '$ip', '$fech', '$fecr', '1', '$ff')"; 
   	 $result = mysql_query($sql);

	session_cache_expire('300');
    session_start();
    session_register("nombre");
    session_register("usu");
    session_register("pas");
    session_register("tipon");
    session_register("profe");
    session_register("rutusu");
    session_register("semestre");
    session_register("mailaca");
	
    $autentificado = "SI";
	 switch($tipon) { 
        case 1: header ("Location: menu.htm"); break;
        case 2: header ("Location: sisadm.php");break;
        case 3: header ("Location: sisprofe.php");break;
        case 4: header ("Location: sisapode.php");break;
        case 5: header ("Location: menualu.php");break;
        case 6: header ("Location: menupa.htm");break;
        case 7: header ("Location: menuconsu.htm");break;
        case 8: header ("Location: menuin.htm");break;

	   } 
	}else{
      //si no existe le mando otra vez a la portada
	  if ($solo==1) 
	  	 header("Location: bajada.php");
	  else
	      header("Location: login.php");
      }
 
?> 
