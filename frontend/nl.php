<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

function decodeTrack($encoded)
{
	return unserialize(gzuncompress(base64_decode($encoded)));
}

if ($_GET['mode'] == 'img')
{
	// Estraggo l'id dell'utente e l'id della news dalla stringa
	$info = decodeTrack($_GET['url']);
	$log['data'] = time();
	$log['azione'] = 'V';
	$log['idUtente'] = $info['i'];
	$log['idNews'] = $info['n'];
	$logNl = new Lista(NL_TRACK);
	$logNl->add($log);

	// A questo punto mostro l'header
  $img = 'imgage/empty.gif';
  // Getting headers sent by the client.
  header('Last-Modified: '.gmdate('D, d M Y H:i:s', time()).' GMT', true, 200);
  header('Content-Length: '.filesize($img));
  header('Content-Type: image/gif');
  echo file_get_contents($img);
}
elseif ($_GET['url'] != '')
{
	$info = decodeTrack($_GET['url']);
	$log = array();
	$log['data'] = time();
	$log['azione'] = 'L';
	$log['idUtente'] = $info['i'];
	$log['idNews'] = $info['n'];
	$log['info'] = $info['t'];
	$log['url'] = $info['u'];
	$logNl = new Lista(NL_TRACK);
	$logNl->add($log);
	redirect($info['u']);
}
elseif ($_GET['mode'] == 'unscribe')
{
	if ($_POST['email'] != '')
		$_GET['email'] = $_POST['email'];

	$info = array();
	$info['email'] = $_GET['email'];
	$smarty->assign('info',$info);

	// Ottengo l'id dell'utente
	$user = $db->query("SELECT * FROM ".NL_UTENTI." WHERE email LIKE '".$_GET['email']."' ",true);
	if ($user['id'] == '')
		$smarty->assign('noUser',true);
	else
	{
		if (($_POST['Conferma'] != '') && (sizeof($_POST['nl_utenti_cat']) > 0))
		{
			// Lo disabilito dalle categorie
			$idDisab = array();
			foreach ($_POST['nl_utenti_cat'] as $idCat)
				$idDisab[] = (int)$idCat;
			$idDisabil = implode(",",$idDisab);
			if ($idDisabil == '')
				$idDisabil = 0;

			$db->query("DELETE FROM ".NL_UTENTI_CATEGORIE." WHERE idCategoria IN (".$idDisabil.") && idUtente = ".(int)$user['id']);

			// Estraggo le categorie da cui si è disabilitato
			$categorie = $db->getData("SELECT * FROM ".NL_CATEGORIE." WHERE id IN (".$idDisabil.")");
			$smarty->assign('disabil',$categorie);

			$smarty->assign('confirmUnscribe',true);
		}
		else
		{
			// Estraggo le categorie a cui è iscritto
			$sql = "SELECT * FROM ".NL_CATEGORIE." WHERE visibile = 1 && id IN (";
			$sql .= " SELECT idCategoria as id FROM ".NL_UTENTI_CATEGORIE." WHERE idUtente = ".(int)$user['id'];
			$sql .= ")";
			$categorie = $db->getData($sql);

			$cat = array();
			foreach ($categorie as $categ)
				$cat[$categ['id']] = $categ['nome'];

			$smarty->assign('nl_utenti_cat_value',$cat);
			if ($_POST['Conferma'] != '')
				$smarty->assign('noselected',true);

			if (sizeof($cat) > 0)
				$smarty->assign('unscribe',true);
			else
				$smarty->assign('noUser',true);
		}

	}
	$smarty->display('nl.tpl');
}
?>
