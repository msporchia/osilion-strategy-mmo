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
  
if ($_GET['mode'] == 'user')
{
	$user = array();
	if ($_GET['id'] != '')
		$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['id']." ",true);
	if (isset($_POST['Cerca']))
	{
		// Verifico cosa mi ha passato
		$user = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '".$_POST['username']."' ",true);
		if ($user['id'] == '')
		{
			$smarty->assign('ricerca',$_POST['username']);
			$smarty->assign('notFound',true);
		}
	}
	if (isset($_POST['Update']))
	{
		$users = new Lista(USERS);
		$users->update($_POST['idUtente'],$_POST['ut']);
		$idUser = $_POST['idUtente'];
		$user = $users->getDetail($_POST['idUtente']);
	}
	if ($user['id'] > 0)
	{
		$smarty->assign('detail',true);
		$smarty->assign('ut',$user);
		
		// Estraggo i villaggi di questo utente
		$vills = $db->getData("SELECT * FROM ".VILLAGE." WHERE idUser = ".(int)$user['id']);
		$smarty->assign('vills',$vills);
	}
	else
		$smarty->assign('search',true);
}
elseif ($_GET['mode'] == 'vill')
{
	$truppe = array();
	$truppe[15]['id'] = 15;
	$truppe[15]['immagine'] = 'Miliziano.gif';
	$truppe[8]['id'] = 8;
	$truppe[8]['immagine'] = 'Guardiarmata.gif';
	$truppe[1]['id'] = 1;
	$truppe[1]['immagine'] = 'Spadaccino.gif';
	$truppe[9]['id'] = 9;
	$truppe[9]['immagine'] = 'Fromboliere.gif';
	$truppe[2]['id'] = 2;
	$truppe[2]['immagine'] = 'Arciere.gif';
	$truppe[10]['id'] = 10;
	$truppe[10]['immagine'] = 'Balestriere.gif';
	$truppe[3]['id'] = 3;
	$truppe[3]['immagine'] = 'Picchiere.gif';
	$truppe[11]['id'] = 11;
	$truppe[11]['immagine'] = 'Paladino.gif';
	$truppe[16]['id'] = 16;
	$truppe[16]['immagine'] = 'Carroguerra.gif';
	$truppe[12]['id'] = 12;
	$truppe[12]['immagine'] = 'Biga.gif';
	$truppe[4]['id'] = 4;
	$truppe[4]['immagine'] = 'Cavaliere.gif';
	$truppe[5]['id'] = 5;
	$truppe[5]['immagine'] = 'Arcierecavallo.gif';
	$truppe[6]['id'] = 6;
	$truppe[6]['immagine'] = 'Lancierecavallo.gif';
	$truppe[7]['id'] = 7;
	$truppe[7]['immagine'] = 'Warlord.gif';
	$truppe[17]['id'] = 17;
	$truppe[17]['immagine'] = 'Catapulta.gif';
	$truppe[100]['id'] = 100;
	$truppe[100]['immagine'] = 'Padrefondatore.gif';

	// Estraggo i dettagli di questo villaggio
	$villaggi = new Lista(VILLAGE);
		
	if (isset($_POST['Update']))
		$villaggi->update($_GET['idVill'],$_POST['vill']);
	if (isset($_POST['Aggiungi']))
	{
		$ris = $_POST['ris'];
		$sql = "UPDATE ".VILLAGE." SET ";
		if ($ris['popolazione'] < 0) $sql .= " popolazione = popolazione ".(float)$ris['popolazione'];
		else $sql .= " popolazione = popolazione + ".(float)$ris['popolazione'];
		
		if ($ris['argilla'] < 0) $sql .= " , argilla = argilla ".(float)$ris['argilla'];
		else $sql .= " , argilla = argilla + ".(float)$ris['argilla'];
		
		if ($ris['pietra'] < 0) $sql .= " , pietra = pietra ".(float)$ris['pietra'];
		else $sql .= " , pietra = pietra + ".(float)$ris['pietra'];
		
		if ($ris['ferro'] < 0) $sql .= " , ferro = ferro ".(float)$ris['ferro'];
		else $sql .= " , ferro = ferro + ".(float)$ris['ferro'];
		
		if ($ris['legno'] < 0) $sql .= " , legno = legno ".(float)$ris['legno'];
		else $sql .= " , legno = legno + ".(float)$ris['legno'];
	
		$sql .= " WHERE id = ".(int)$_GET['idVill'];
		$db->query($sql);
		
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$_GET['idVill'],true);
		if ($vill['popolazione'] < 0) $vill['popolazione'] = 0;
		if ($vill['argilla'] < 0) $vill['argilla'] = 0;
		if ($vill['pietra'] < 0) $vill['pietra'] = 0;
		if ($vill['ferro'] < 0) $vill['ferro'] = 0;
		if ($vill['legno'] < 0) $vill['legno'] = 0;
		$villaggi->update($_GET['idVill'],$vill);
	}
	if (isset($_POST['Applica']))
	{
		$stringa = '';
		foreach ((array)$_POST['truppa'] as $id => $quantita)
			if (($id != '') && ($quantita > 0))
				$stringa .= $id.','.floor($quantita).'+';
		
		$vill = $villaggi->getDetail($_GET['idVill']);
		$vill['troop_array'] = $stringa;
		$villaggi->update($_GET['idVill'],$vill);
	}
	
	$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$_GET['idVill'],true);
	$smarty->assign('vill',$vill);
	
	// Estraggo le varie truppe
	$truppa = explode('+', $vill['troop_array']);
	$troop = array();
	foreach($truppa as $trupp)
	{
		$dettagli = explode(',',$trupp);
		if ($dettagli[0] != '')
			if ($decimali)
				$troop[$dettagli[0]] = $dettagli[1];
			else
				$troop[$dettagli[0]] = floor($dettagli[1]);
	}
	
	foreach ($truppe as $idTrup => $trup)
		$truppe[$idTrup]['num'] = $troop[$idTrup];
	
	$smarty->assign('truppe',$truppe);
	
	$smarty->assign('detailVill',true);
}
elseif ($_GET['mode'] == 'cron')
{
	$smarty->assign('cron',true);
}
elseif ($_GET['mode'] == 'logs')
{
	$smarty->assign('logs',true);
}
// Mostro la pagina di presentazione
$smarty->display("admin.tpl");
?>
