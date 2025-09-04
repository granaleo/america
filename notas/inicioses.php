<?php
session_start(); 
 
if (!session_is_registered('usu')) { 
	echo '<script type="text/javascript" language="javascript1.2">';
	$host = $_SERVER["SERVER_NAME"]; 
	echo 'top.location.href = "http://'.$host.'/montemar";';
    echo '</script>';
    echo '</head>';

} 
?>