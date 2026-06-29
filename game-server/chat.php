<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

// Lo faccio dopo così ho già i dati aggiornati
inizializza();
define('CHAT','chat');

$lastDel = $memcache->get(SERVERNAME.':bot:chat_lastDelete');
$maxLast = 60*CHAT_MAX_TIME;
$lastDel = '';
if (($lastDel == '') || (time()-$lastDel > $maxLast))
{
	$db->query("DELETE FROM ".CHAT." WHERE time < ".(time()-$maxLast));
	$memcache->set(SERVERNAME.':bot:chat_lastDelete',time(), false, 0);
}

// Estraggo le ultime 10 frasi della chat
$chat = $db->getData("SELECT * FROM ".CHAT." ORDER BY id DESC LIMIT 0,90");
$lastId = 0;
foreach ($chat as $id => $cha)
{
	$chat[$id]['messaggio'] = chat_elaboraMsg($cha['messaggio']);
	if ($cha['id'] > $lastId) $lastId = $cha['id'];
}
$chat = array_reverse($chat);
$smarty->assign('chat',$chat);
// Last Id
$smarty->assign('chat_lastId',$lastId);
$smarty->assign('chat_page',true);
// Aggiungo le info x il footer
footer();

// Mostro a video le informazioni
$smarty->display("chat.tpl");
?>
