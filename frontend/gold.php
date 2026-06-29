<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

head();
if (!$masterLogin->isLogged())  redirect('/login.html');

// Estraggo quanti gold ha l'utente
$numGold = $masterLogin->user['gold'];
$smarty->assign('listaGold',$listaGold);
$smarty->assign('numGold',$numGold);
$smarty->display("gold.tpl");
?>
