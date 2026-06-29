<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if (isset($_GET['empty']))
	$db->query("TRUNCATE TABLE debug");
	
$debugResult = array();
$db->fillArray("SELECT * FROM debug ORDER BY id",$debugResult);

$smarty->assign("debug",$debugResult);
$smarty->display("debug.tpl");
?>