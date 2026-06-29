<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
//if (!$loginManager->isLogged()) redirect("login.php");

inizializza();
// Verifico se l'utente è loggato
$idQuest = $_GET['idQuest'];
if (!isSetID($idQuest)) $idQuest = 1;
define('FAQ','faq');
// Ottengo le risposte a queste domande
$att = $db->query("SELECT * FROM ".FAQ." WHERE id = ".(int)$idQuest,true);
$att['domanda'] = utf8_decode($att['domanda']);
$att['risposta'] = utf8_decode($att['risposta']);

if (isSetID($_SESSION['old_faq']))
{
	$old = $db->query("SELECT * FROM ".FAQ." WHERE id = ".(int)$_SESSION['old_faq'],true);
	$old['domanda'] = utf8_decode($old['domanda']);
	$old['risposta'] = utf8_decode($old['risposta']);
	$smarty->assign('old',$old);
}
elseif (isSetID($att['idPadre']))
{
	$old = $db->query("SELECT * FROM ".FAQ." WHERE id = ".(int)$att['idPadre'],true);
	$old['domanda'] = utf8_decode($old['domanda']);
	$old['risposta'] = utf8_decode($old['risposta']);
	$smarty->assign('old',$old);
}
if ($att['id'] > 1)
	$_SESSION['old_faq'] = $att['id'];
$child = $db->getData("SELECT * FROM ".FAQ." WHERE idPadre = ".(int)$att['id']." ORDER BY ordine");
if (sizeof($child) <= 0)
{
	$child = $db->getData("SELECT * FROM ".FAQ." WHERE idPadre = ".(int)$att['idPadre']." && id != ".$att['id']." ORDER BY ordine ");
	foreach ((array)$child as $idC => $chi)
		if ($chi['ordine'] < $att['ordine'])
			unset($child[$idC]);
}
foreach ((array)$child as $idC => $chi)
	$child[$idC]['domanda'] = utf8_decode($chi['domanda']);

$padre = $att;
$padri = array();
while ($padre['idPadre'] > 0)
{
	$padre = $db->query("SELECT * FROM ".FAQ." WHERE id = ".(int)$padre['idPadre'],true);
	//$padre['domanda'] = 'Torniamo a .. '.utf8_encode($padre['domanda']);
	if ($padre['idPadre'] <= 0)
		$padre['domanda']  = 'Parlami di nuovo di Osilion, c\'&egrave; altro da sapere?';
	$padri[] = $padre;
}


$smarty->assign('att',$att);
$smarty->assign('child',$child);
$smarty->assign('padri',$padri);
$smarty->display('faq.tpl');
?>
