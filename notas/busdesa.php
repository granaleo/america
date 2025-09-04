<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 


</script> 

</head>

<?php
if (!$cod_ds){
    require('desarrollo.php');
	exit;
}
include('sqlconect.php');include('fecha.php');
$cod_ds=strtoupper($cod_ds);
$ssql = "SELECT * FROM desasoci WHERE cod_ds='$cod_ds'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);

$deta=$row["deta_ds"];
$area1=$row["area1_ds"];
$objetivo1=$row["objetivo1_ds"];
$campo11=$row["campo11_ds"];
$campo12=$row["campo12_ds"];
$campo13=$row["campo13_ds"];
$campo14=$row["campo14_ds"];
$campo15=$row["campo15_ds"];
$objetivo11=$row["objetivo11_ds"];
$campo16=$row["campo16_ds"];
$campo17=$row["campo17_ds"];
$campo18=$row["campo18_ds"];
$campo19=$row["campo19_ds"];
$campo20=$row["campo20_ds"];

$area2=$row["area2_ds"];
$objetivo2=$row["objetivo2_ds"];
$campo21=$row["campo21_ds"];
$campo22=$row["campo22_ds"];
$campo23=$row["campo23_ds"];
$campo24=$row["campo24_ds"];
$campo25=$row["campo25_ds"];
$objetivo21=$row["objetivo21_ds"];
$campo26=$row["campo26_ds"];
$campo27=$row["campo27_ds"];
$campo28=$row["campo28_ds"];
$campo29=$row["campo29_ds"];
$campo30=$row["campo30_ds"];

$area3=$row["area3_ds"];
$objetivo3=$row["objetivo3_ds"];
$campo31=$row["campo31_ds"];
$campo32=$row["campo32_ds"];
$campo33=$row["campo33_ds"];
$campo34=$row["campo34_ds"];
$campo35=$row["campo35_ds"];
$objetivo31=$row["objetivo31_ds"];
$campo36=$row["campo36_ds"];
$campo37=$row["campo37_ds"];
$campo38=$row["campo38_ds"];
$campo39=$row["campo39_ds"];
$campo40=$row["campo40_ds"];

$area4=$row["area4_ds"];
$objetivo4=$row["objetivo4_ds"];
$campo41=$row["campo41_ds"];
$campo42=$row["campo42_ds"];
$campo43=$row["campo43_ds"];
$campo44=$row["campo44_ds"];
$campo45=$row["campo45_ds"];
$objetivo41=$row["objetivo41_ds"];
$campo46=$row["campo46_ds"];
$campo47=$row["campo47_ds"];
$campo48=$row["campo48_ds"];
$campo49=$row["campo49_ds"];
$campo50=$row["campo50_ds"];

$area5=$row["area5_ds"];
$objetivo5=$row["objetivo5_ds"];
$campo51=$row["campo51_ds"];
$campo52=$row["campo52_ds"];
$campo53=$row["campo53_ds"];
$campo54=$row["campo54_ds"];
$campo55=$row["campo55_ds"];
$objetivo51=$row["objetivo51_ds"];
$campo56=$row["campo56_ds"];
$campo57=$row["campo57_ds"];
$campo58=$row["campo58_ds"];
$campo59=$row["campo59_ds"];
$campo60=$row["campo60_ds"];


$nrocorr=0;

if (!$row){ $reg="s";
} else { $reg="n"; }
?>

<form action="grabadesa.php" method="post" name="alumno">
  <h2>&nbsp;&nbsp; Edici&oacute;n Desarrollo Personal y Social</h2>
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
    <tr> 
      <td width="21%"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          Unico : </font></div></td>
      <td width="79%"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="cod" type="text" id="cod" value="<?php echo $cod_ds ?>" size="3" maxlength="3" readonly>
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Descripci&oacute;n 
          : </font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="deta" type="text" id="deta" value="<?php echo $deta  ?>" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Area I 
        <input name="area1" type="text" id="area1" value="<?php echo $area1  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo1" type="text" id="objetivo1" value="<?php  echo $objetivo1   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo11" type="text" id="campo11" value="<?php  echo $campo11   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo12" type="text" id="campo12" value="<?php  echo $campo12   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo13" type="text" id="campo13" value="<?php  echo $campo13   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo14" type="text" id="campo124" value="<?php  echo $campo14   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo15" type="text" id="campo15" value="<?php  echo $campo15   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo11" type="text" id="objetivo11" value="<?php  echo $objetivo11  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo16" type="text" id="campo16" value="<?php  echo $campo16   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo17" type="text" id="campo17" value="<?php  echo $campo17   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo18" type="text" id="campo18" value="<?php  echo $campo18   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo19" type="text" id="campo124" value="<?php  echo $campo19   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo20" type="text" id="campo20" value="<?php  echo $campo20   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Area II 
        <input name="area2" type="text" id="area13" value="<?php echo $area2  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo2" type="text" id="objetivo2" value="<?php  echo $objetivo2   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo21" type="text" id="campo21" value="<?php  echo $campo21   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo22" type="text" id="campo22" value="<?php  echo $campo22   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo23" type="text" id="campo23" value="<?php  echo $campo23   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo24" type="text" id="campo124" value="<?php  echo $campo24   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo25" type="text" id="campo25" value="<?php  echo $campo25   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo21" type="text" id="objetivo21" value="<?php  echo $objetivo21   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo26" type="text" id="campo26" value="<?php  echo $campo26   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo27" type="text" id="campo27" value="<?php  echo $campo27   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo28" type="text" id="campo282" value="<?php  echo $campo28   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo29" type="text" id="campo124" value="<?php  echo $campo29   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo30" type="text" id="campo30" value="<?php  echo $campo30   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Area III 
        <input name="area3" type="text" id="area2" value="<?php echo $area3  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo3" type="text" id="objetivo3" value="<?php  echo $objetivo3   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo31" type="text" id="campo31" value="<?php  echo $campo31   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo32" type="text" id="campo32" value="<?php  echo $campo32   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo33" type="text" id="campo33" value="<?php  echo $campo33   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo34" type="text" id="campo124" value="<?php  echo $campo34   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo35" type="text" id="campo35" value="<?php  echo $campo35   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo31" type="text" id="objetivo31" value="<?php  echo $objetivo31   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo36" type="text" id="campo36" value="<?php  echo $campo36   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo37" type="text" id="campo37" value="<?php  echo $campo37   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo38" type="text" id="campo38" value="<?php  echo $campo38   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo39" type="text" id="campo124" value="<?php  echo $campo39   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo40" type="text" id="campo40" value="<?php  echo $campo40   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Area IV 
        <input name="area4" type="text" id="area3" value="<?php echo $area4  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo4" type="text" id="objetivo4" value="<?php  echo $objetivo4   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo41" type="text" id="campo41" value="<?php  echo $campo41   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo42" type="text" id="campo42" value="<?php  echo $campo42   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo43" type="text" id="campo43" value="<?php  echo $campo43   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo44" type="text" id="campo124" value="<?php  echo $campo44   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo45" type="text" id="campo45" value="<?php  echo $campo45   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo41" type="text" id="objetivo41" value="<?php  echo $objetivo41   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo46" type="text" id="campo46" value="<?php  echo $campo46   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo47" type="text" id="campo47" value="<?php  echo $campo47   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo48" type="text" id="campo48" value="<?php  echo $campo48   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo49" type="text" id="campo124" value="<?php  echo $campo49   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo50" type="text" id="campo50" value="<?php  echo $campo50   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Area V 
        <input name="area5" type="text" id="area3" value="<?php echo $area5  ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo5" type="text" id="objetivo5" value="<?php  echo $objetivo5   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo51" type="text" id="campo51" value="<?php  echo $campo51   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo52" type="text" id="campo52" value="<?php  echo $campo52   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo53" type="text" id="campo53" value="<?php  echo $campo53   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo54" type="text" id="campo124" value="<?php  echo $campo54   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo55" type="text" id="campo55" value="<?php  echo $campo55   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Objetivo 
        : 
        <input name="objetivo51" type="text" id="objetivo51" value="<?php  echo $objetivo51   ?>" size="80" maxlength="110">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a) 
        <input name="campo56" type="text" id="campo56" value="<?php  echo $campo56   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b) 
        <input name="campo57" type="text" id="campo57" value="<?php  echo $campo57   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c) 
        <input name="campo58" type="text" id="campo58" value="<?php  echo $campo58   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d) 
        <input name="campo59" type="text" id="campo124" value="<?php  echo $campo59   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;e) 
        <input name="campo60" type="text" id="campo60" value="<?php  echo $campo60   ?>" size="80" maxlength="125">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="2"> <div align="center"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="gra" type="submit" class="marquesina" id="gra" value="Grabar">
          &nbsp;&nbsp;&nbsp; 
          <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
          &nbsp;&nbsp;&nbsp; 
          <input name="vol" type="submit" class="marquesina" id="vol" value="Volver">
          </font></div></td>
    </tr>
  </table>

  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</form>