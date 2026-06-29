<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if (!$masterLogin->isLogged())
  redirect("/");
if (!$masterLogin->user['admin'] > 0)
	redirect("/");

$ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
if ($ser['id'] == '')
	redirect('/');

head();
$smarty->assign('ser',$ser);

// ATTENZIONE: Annullo il link al db master..
$db = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);

$idQuest = $_GET['idQuest'];
if (!isSetID($idQuest)) $idQuest = 1;

if (isset($_POST['Salva']))
{
	$db->query("UPDATE ".FAQ." SET domanda = '".$_POST['domanda']."' , risposta = '".$_POST['risposta']."' WHERE id = ".(int)$idQuest);
}
elseif (isset($_POST['Aggiungi']))
{
	if ($_POST['ordine'] == '')
	{
		$ord = $db->query("SELECT ordine FROM ".FAQ." WHERE idPadre = ".(Int)$idQuest." ORDER BY ordine DESC",true);
		$_POST['ordine'] = $ord['ordine']+1;
	}
	$db->query("INSERT INTO ".FAQ." SET idPadre = ".(int)$idQuest.", domanda = '".$_POST['domanda']."', ordine=".(int)$_POST['ordine']." ");
}
elseif (isset($_POST['Ordina']))
{
	foreach ((array)$_POST['ordine'] as $idO => $ord)
		$db->query("UPDATE ".FAQ." SET ordine = ".(int)$ord." WHERE id = ".(int)$idO);
}
elseif ($_GET['delete'] != '')
{
	$db->query("DELETE FROM ".FAQ." WHERE id = ".(Int)$_GET['delete']);
}

// Ottengo le risposte a queste domande
$att = $db->query("SELECT * FROM ".FAQ." WHERE id = ".(int)$idQuest,true);
$child = $db->getData("SELECT * FROM ".FAQ." WHERE idPadre = ".(int)$att['id']." ORDER BY ordine");

$smarty->assign('att',$att);
$smarty->assign('child',$child);
// Mostro la pagina di presentazione
$smarty->display("faq.tpl");
?>
