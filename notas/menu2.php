<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
  ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<!-- saved from url=(0049)http://siemens.eurofull.com/admin/cabecerapie.asp -->
<HTML><HEAD>
<TITLE>Administración del sitio</TITLE>
<META http-equiv=Content-Type content="text/html; charset=windows-1252">
<script language="javascript1.2" src="main.js"></script>

<LINK href="estilo.css" rel=stylesheet >

<META content="MSHTML 6.00.2800.1276" name=GENERATOR>
<script language="JavaScript" type="text/JavaScript">
<!-- 
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
//-->


// -->

</script>
<style type="text/css">
<!--
.Estilo2 {color: #000066; font-weight: bold; }
.Estilo3 {color: #660000}
.Estilo5 {color: #FFFF00; }
.Estilo6 {color: #FF0000}
-->
</style>
</HEAD>
<BODY leftMargin=0 topMargin=0>
<table width="100%" border="0" background="images/insi.gif">
  <tr>
    <td><p>&nbsp;</p>
    <p>&nbsp;</p>
    </td>
  </tr>
  <tr> 
    <td><div align="center" class="Estilo2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
	<?php   echo $cache_time = session_cache_expire().'<br>'.$nombre;   	
	//echo '<br>'.$cache_limiter = session_cache_limiter();
	 
	?>
    </font></div></td>
  </tr>
  <tr>
    <td><div align="center" class="Estilo2"><font size="3" face="Verdana, Arial, Helvetica, sans-serif"> 
        <?php switch($tipon) { 
        case 1: print ("Supervisor"); break;
        case 2: print ("Administrativo");break;
        case 3: print ("Profesor");break;
        case 4: print ("Apoderado");break;
        case 5: print ("Alumnos");break;
        case 6: print ("Pagos");break;
        case 7: print ("Consultas");break;
        case 8: print ("Inspectoria");break;

	   }
	   ?>
        </font></div></td>
  </tr>
  <tr> 
    <td><div align="center" class="Estilo2"><font size="3" face="Verdana, Arial, Helvetica, sans-serif">
        <?php switch($semestre) { 
        case 1: print ("1er Trimestre"); break;
        case 2: print ("2do Trimestre");break;
        case 3: print ("3er Trimestre");break;
		
	   }
	   ?>
        </font></div></td>
  </tr>
</table>

<table  width="100%" border=0 cellpadding=0 cellspacing=0 bgcolor="#336699">
  <tbody>
    <tr> 
      
    </tr>
    <tr> 
      <td height="600" colspan=2 valign=top bgcolor=#3399CC> <table cellspacing=0 cellpadding=2 width="100%" border=0>
          <tbody>
            <tr> 
              <td class=tituloprimernivel id=tib 
          
          width="100%" name="tib"><div align="center"><a 
            href="salir.php" target="_top" class=Estilo5 Estilo4 id=tdovr>Cerrar 
                  y Salir</a></div></td>
            </tr>
            <tr> 
              <td height="22" class=tituloprimernivel 
          onClick="javascript:showLevel2('topmenuadmin1');"> <div align="center"> 
                  <p class="Estilo5">Gestión de Maestros</p>
                </div></td>
            </tr>
          </tbody>
        </table>
        <div id=topmenuadmin1 style="DISPLAY: none"> 
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td height="23" class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin1','img1')"><img src="plus.png" width="11" height="11" border="0" 
            id=img1> 	Edicion de Maestros</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin1 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" name="tib"><a 
            href="instituc.php" target="main" class=letraceldasmenulateral id=tdovr><font 
            face=Webdings>4</font>Instituci&oacute;n</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" name="tib"><a 
            href="tipoen.php?cat=0&col=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Tipos de Ense&ntilde;anza</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" name="tib"><a 
            href="subsestab.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Subsectores</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" name="tib"><a 
            href="profesor.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Profesores/Administ.</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral id=tib 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%" name="tib"><a 
            href="cursos.php?cat=0&col=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Cursos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a 
            href="alumno.php" target="main" class=letraceldasmenulateral id=tdovr><font 
            face=Webdings>4</font>Alumnos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="alumcurso.php?cte=0&cnc=0&cle=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Nomina x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="subscurso.php?cte=0&cnc=0&cle=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Subsector x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="usuario.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Usuarios</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="desarrollo.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Areas de Desarrollo </a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="desacurso.php?cte=0&cnc=0&cle=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Areas de Desarrollo x Curso </a></td>
              </tr>
              <tr> 
                <td height="19" class=celdasmenulateral 
          onClick=mClk(this); 
          onMouseOver="this.className='celdasmenulateralover';" onMouseOut="this.className='celdasmenulateral';"><a 
            href="notiedit.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Noticias / Eventos</a></td>
              </tr>
              <tr> 
                <td height="19" class=celdasmenulateral 
          onClick=mClk(this); 
          onMouseOver="this.className='celdasmenulateralover';" onMouseOut="this.className='celdasmenulateral';"><a 
            href="envionoti.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Envio de Noticias/Eventos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="prusintesis.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Habilitar Examenes Anuales</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="semestre.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font><span class="Estilo6">Cambio de Trimestre</span></a></td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="cambioano.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font><span class="Estilo6">Cambio de A&ntilde;o</span></a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="bloqueo.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Bloqueo/Desbloqueo de Cuentas Usuarios</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin2','img2')"><img src="minus.png" width="11" height="11" 
            id=img2> Generador Acad&eacute;mico</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin2 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td 
          width="100%" height="21" class=celdasmenulateral 
          onClick=mClk(this); 
          onMouseOver="this.className='celdasmenulateralover';" onMouseOut="this.className='celdasmenulateral';"><a 
            href="confcurso.php?cat=0&col=0&nrc=0"  target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font><span class="Estilo5">Confeccion de Cursos</span></a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin3','img3')"><img src="minus.png" width="11" height="11" 
            id=img3> Impresi&oacute;n de 
                  Maestros</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin3 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a 
            href="impalumno.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Alumnos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="impalucur.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Alumnos x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="retirado.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Alumnos retirados</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="ingresado.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Alumnos ingresados</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="incompleto.php?cte=0&cnc=0&cle=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Alumnos Incompletos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="vacante.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Vacantes x Cursos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="familias.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Informe Familias</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="regalu.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Registro de Alumnos x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="regmatricula.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Registro de Matrícula</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="hojavida.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Hoja de Vida x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="infedadpar.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Informe de Edades de Parvulos</a></td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="infedadbas.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Informe de Edades de B&aacute;sicos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a 
            href="infaposup.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Informe de Apoderados/Suplentes</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin4','img4')"><img src="minus.png" width="11" height="11" 
            id=img4> Gestion Ministerial</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin4 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="tipoense.php" target="main"><font 
            face=Webdings>4</font>Tipos de Ense&ntilde;anza</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="planprog.php" target="main"><font 
            face=Webdings>4</font>Planes y Programas</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="subsector.php" target="main"><font 
            face=Webdings>4</font>Subsectores</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="ematricula.php" target="main"><font 
            face=Webdings>4</font>Generar Matriculas Inicial</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="eacta.php" target="main"><font 
            face=Webdings>4</font>Generar Actas Finales</a></td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detacta.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Imprimir Actas </a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <table cellspacing=0 cellpadding=2 width="100%" border=0>
          <tbody>
            <tr> 
              <td class=tituloprimernivel 
          onClick="javascript:showLevel2('topmenuadmin2');"><div align="center" class="Estilo3">&nbsp;<span class="Estilo5">Gestión 
                  de Notas</span></div></td>
            </tr>
          </tbody>
        </table>
        <div id=topmenuadmin2 style="DISPLAY: none"> 
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin6','img6')"><img src="minus.png" width="11" height="11" 
            id=img6> Ingreso de Notas</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin6 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a 
            href="ingnotasup.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Ingreso x supervisor</a> </td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="ingnotapro.php?cris=0&prs=0" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Ingreso x Profesor</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a 
            href="ingprocon.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Ingreso de Promedios (Conceptos)</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin8','img8')"><img src="minus.png" width="11" height="11" 
            id=img8> Consultas de Notas</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin8 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="notacurso.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Resumen notas x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detnotcur.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Notas Parciales x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detnotsem.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Notas Trimestre x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detnotanu.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Informe Anual x Curso</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detceranu.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Certificado de Estudios</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="detnotsub.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Det. notas x Subsesctor</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" ><a 
            href="calendario.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Creacion Calendario de Notas</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" ><a 
            href="eximir.php" target="main" class=letraceldasmenulateral><font 
            face=Webdings>4</font>Eximir Examen Anual</a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <table cellspacing=0 cellpadding=2 width="100%" border=0>
          <tbody>
            <tr> 
              <td class=tituloprimernivel 
          onClick="javascript:showLevel2('topmenuadmin3');"><div align="center" class="Estilo3">&nbsp;<span class="Estilo5">Gestión 
                  de Cursos</span></div></td>
            </tr>
          </tbody>
        </table>
        <div id=topmenuadmin3 style="DISPLAY: none"> 
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin9','img9')"><img src="minus.png" width="11" height="11" 
            id=img9> Edici&oacute;n Trimestral</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin9 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="inasiatra.php?cte=0&cnc=0&cle=0&alu=0" target="main"><font 
            face=Webdings>4</font>Inasistencias/Atrasos</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="desalumno.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Editar Desarrollo Personal x Alumnos</a></td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="infatrasos.php" target="main"><font 
            face=Webdings>4</font>Informe de Atrasos x d&iacute;a</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="infinasis.php" target="main"><font 
            face=Webdings>4</font>Informe de Inasistencias x d&iacute;a</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin10','img10')"><img src="minus.png" width="11" height="11" 
            id=img10> Edicion Subsectores</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin10 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="exime.php?cte=0&cnc=0&cle=0&alu=0&subs=0" target="main"><font 
            face=Webdings>4</font>Eximisiones</a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <table cellspacing=0 cellpadding=2 width="100%" border=0>
          <tbody>
            <tr> 
              <td class=tituloprimernivel 
          onClick="javascript:showLevel2('topmenuadmin4');"><div align="center">&nbsp;<span class="Estilo5">Gestión 
                  de Consultas</span></div></td>
            </tr>
          </tbody>
        </table>
        <div id=topmenuadmin4 style="DISPLAY: none"> 
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin12','img12')"><img src="minus.png" width="11" height="11" 
            id=img12> Consulta de Profesores</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin12 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="notaprofe.php?cte=0" target="main"><font 
            face=Webdings>4</font>Ingreso de Notas</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin13','img13')"><img src="minus.png" width="11" height="11" 
            id=img13> Consulta de Alumnos</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin13 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="entrega.php" target="main"><font 
            face=Webdings>4</font>Entrega de Claves </a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="registro.php?cte=0&cnc=0&cle=0" target="main"><font 
            face=Webdings>4</font>Registro de Alumnos x Curso</a></td>
              </tr>
            </tbody>
          </table>
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin14','img14')"><img src="minus.png" width="11" height="11" 
            id=img14> Monitoreo Usuario</td>
              </tr>
            </tbody>
          </table>
          
          <table id=menuadmin16 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="monprofe.php" target="main"><font 
            face=Webdings>4</font>Monitoreo x Profesor</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" 
          width="100%"><a class=letraceldasmenulateral 
            href="monapo.php" target="main"><font 
            face=Webdings>4</font>Monitoreo x Apoderados</a></td>
              </tr>
            </tbody>
          </table>
        </div>
		  <table cellspacing=0 cellpadding=2 width="100%" border=0>
          <tbody>
            <tr> 
              <td bgcolor="#33CCCC" class=tituloprimernivel 
          onClick="javascript:showLevel2('topmenuadmin6');"><div align="center">&nbsp;<span class="Estilo5">Gesti&oacute;n 
              Biblioteca</span></div></td>
            </tr>
          </tbody>
        </table>
<div id=topmenuadmin6 style="DISPLAY: none"> 
          <table cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr> 
                <td height="20" class=titulomenulateral 
          onClick="javascript:showLevel('menuadmin18','img18');swapvalorcookie(18);"><img src="minus.png" width="11" height="11" 
            id=img17> Edici&oacute;n Registros</td>
              </tr>
            </tbody>
          </table>
          <table id=menuadmin18 cellspacing=0 cellpadding=2 width="100%" border=0>
            <tbody>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="tipomat.php" target="main"><font 
            face=Webdings>4</font>Tipo de Material</a></td>
              </tr>
              <tr>
                <td class=celdasmenulateral 
          onMouseOver="this.className='celdasmenulateralover';" 
          onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';"><a class=letraceldasmenulateral 
            href="ubicalibro.php" target="main"><font 
            face=Webdings>4</font>Ubicación</a></td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="tema.php" target="main"><font   face=Webdings>4</font>Temas</a> 
                </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="estado.php" target="main"><font   face=Webdings>4</font>Estados del Material</a> 
                </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="maebiblio.php" target="main"><font   face=Webdings>4</font>Maestro 
                  Biblioteca</a> </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="emibarra.php" target="main"><font   face=Webdings>4</font>Emisión de códigos</a> </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="emicredencial.php" target="main"><font   face=Webdings>4</font>Emisión de Credencial</a> </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral 
                    href="credencial.php" target="main"><font   face=Webdings>4</font>Datos de Credencial</a> </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral
                    href="movilibro.php" target="main"><font   face=Webdings>4</font>Movimiento de Libros</a> </td>
              </tr>
              <tr> 
                <td class=celdasmenulateral  onMouseOver="this.className='celdasmenulateralover';" 
                  onClick=mClk(this); onMouseOut="this.className='celdasmenulateral';" width="100%"><a class=letraceldasmenulateral
                    href="infolibro.php" target="main"><font   face=Webdings>4</font>Informe de Biblioteca</a> </td>
              </tr>

            </tbody>
          </table>
        </div>
      </td>
      <td width="10" align=middle valign=top bordercolor="#336699" bgcolor="#336699"> 
        <table cellspacing=0 cellpadding=3 width="100%">
          <tbody>
            <tr class=titulomenulateral 
          style="BORDER-TOP: 0px; BORDER-BOTTOM: 0px"></tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table> 
</BODY>
</HTML>