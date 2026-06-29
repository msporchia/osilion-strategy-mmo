<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

$ieri = mktime(date('h'),date('i'),date('s'),date('m'),date('d')-1,date('Y'));
$info = $db->query("SELECT COUNT(*) as num FROM users WHERE lastLogin >= ".$ieri,true);
echo $info['num'].' hanno effettuato il login da ieri ';
?>
