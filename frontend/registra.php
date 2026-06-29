<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');


head();

// Segnalo quale server è
$smarty->assign('num',$_GET['num']);

// Mostro la pagina di presentazione
$smarty->display("registra.tpl");
?>
