<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

$smarty->assign('pagina',$_GET['name']);
head();
// Mostro la pagina di presentazione
$smarty->display("static.tpl");
?>
