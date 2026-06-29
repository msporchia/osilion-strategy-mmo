<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if (isset($_GET['empty']))
	$db->query("TRUNCATE TABLE log");

$logResult = array();
$db->fillArray("SELECT * FROM log ORDER BY id",$logResult);

$smarty->assign("log",$logResult);
$smarty->display("log.tpl");
?>