<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

// Trovo le informazioni del villaggio
$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
if ($vill['idAlleanza'] <= 0)
	redirect("generale.php");

// Verifico se ho i permessi di editare
$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
$permessi = false;
$ruolo = $db->query($sql,true);
if (($ruolo['fondatore'] == 1) || ($ruolo['villaggi'] == 1))
	$permessi = true;

if (isset($_POST['Salva']))
{
	if ($permessi)
	{
		$sql = " UPDATE ".VILLAGE." SET ";
		$sql .= " imp_raid = '".(int)$_POST['imp_raid']."' ";
		$sql .= " WHERE id = '".(int)$loginManager->user['idVillaggio']."' ";
		$db->query($sql);
	}
}

inizializza();
$smarty->assign('permessi',$permessi);

if ($_GET['mode'] == 'rimanda')
{
	if ($permessi)
	{
		// Verifico che nn mi stia facendo qualche scherzetto
		$sql = "SELECT ".VILLAGE.".x, ".VILLAGE.".y ,".RINFORZI.".id";
		$sql .= " FROM ".VILLAGE." JOIN ".RINFORZI." ON ".VILLAGE.".id = ".RINFORZI.".idVillaggio ";
		$sql .= " WHERE ".RINFORZI.".id = ".(int)$_GET['idRinforzo']." && ";
		$sql .= " (".VILLAGE.".idAlleanza > 0 && ".VILLAGE.".idAlleanza = ".(int)$loginManager->user['idAlleanza'].") ";
		$rinfo = $db->query($sql,true);
		if ($rinfo['x'] != '')
			$troopManager->rimandaTutto($rinfo['id'],$rinfo['x'],$rinfo['y']);		
	}
	redirect('generale.php');
}

if ($_GET['mode'] == 'rimandaTutto')
{
	if ($permessi)
	{
		// Estraggo i rinforzi e verifico che nn mi stia facendo qualche scherzetto
		$sql = "SELECT ".VILLAGE.".x, ".VILLAGE.".y ,".RINFORZI.".id ";
		$sql .= " FROM ".VILLAGE." JOIN ".RINFORZI." ON ".VILLAGE.".id = ".RINFORZI.".idVillaggio ";
		$sql .= " WHERE ".VILLAGE.".id = ".(int)$_GET['idVill']." && ";
		$sql .= " (".VILLAGE.".idAlleanza > 0 && ".VILLAGE.".idAlleanza = ".(int)$loginManager->user['idAlleanza'].") ";
	
		$rinforzi = $db->getData($sql);
		foreach ((array)$rinforzi as $rinfo)
			if ($rinfo['x'] != '')
				$troopManager->rimandaTutto($rinfo['id'],$rinfo['x'],$rinfo['y']);		
	}
	redirect('generale.php');
}

if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	// Vedo se ci sono movimenti in corso da/verso questo vllaggio
	$movimenti = array();
	$sql = "SELECT * FROM ".TRUPPE." WHERE ";
	$sql .= " ( d_x = '".$vill['x']."' && d_y = '".$vill['y']."' )";
	$sql .= " || ( s_x = '".$vill['x']."' && s_y = '".$vill['y']."' )";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		 $temp['arrivo'] = date("d-m H:i:s",$temp['end']);
		 if ($temp['mission'] == ATTACCA)
				$temp['missione'] = 'Attacco';
		 if ($temp['mission'] == RINFORZO)
				$temp['missione'] = 'Rinfozo';
		 if ($temp['mission'] == RITORNO)
				$temp['missione'] = 'Ritorno';
		 if ($temp['mission'] == CATAPULTA)
				$temp['missione'] = 'Demolisci';
		 if ($temp['mission'] == ASSEDIO)
				$temp['missione'] = 'Assedio';
		 $movimenti[] = $temp;
	}

	// Guardo i rinforzi alleati presenti nel villaggio
	$alleati = array();
	$sql = "SELECT ".RINFORZI.".*, ".USERS.".username ";
	$sql .= " FROM ".RINFORZI." JOIN ".USERS." ON ".RINFORZI.".idUser = ".USERS.".id ";
	$sql .= " WHERE idVillaggio = '".(int)$vill['id']."'";
	$result = $db->getData($sql);
	foreach ((array)$result as $temp)
	{
		 $temp['troop'] = $troopManager->troopToArray($temp['troop_array']);
		 if ($temp['troop'])
				foreach ($temp['troop'] as $id => $quantita)
				{
					 $temp['truppe'][$id]['id'] = $id;
					 $temp['truppe'][$id]['quantita'] = $quantita;
					 $temp['truppe'][$id]['nome'] = $casermaManager->dati[$id]['nome'];
					 $temp['truppe'][$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
				}

		 $alleati[] = $temp;
	}


	// Mostro a video le informazioni
	$smarty->assign("alleati",$alleati);
	$smarty->assign("opzioni",true);
	$smarty->assign("movimentiTroop",$movimenti);
	$smarty->assign("show",true);

	// Aggiungo le info x il footer
	footer();

	$smarty->display("agenerale.tpl");
}

?>
