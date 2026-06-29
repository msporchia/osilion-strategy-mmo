<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($loginManager->user['villAlleanza']) redirect("avillage.php");

if ($_GET['mode'] == 'addestra')
{
	$truppe = array();
	$truppe[$_GET['idTruppa']] = $_GET['quantita'];

	$info = $casermaManager->addCaserma($loginManager->user['idVillaggio'],$truppe);
	if ($info != '')
	{
		header('charset=utf-8');
		$reply = array();
		$reply['info'] = $info;
		echo json_encode($reply);
		exit;
	}

	updateAll();
	exit;
}
if ($_GET['mode'] == 'deaccoda')
{
	$casermaManager->deaccoda($loginManager->user['id'],$_GET['id']);
	updateAll();
	exit;
}
// Vedo se mi ha inviato delle truppe da fare
if (isset($_POST['Addestra']))
{
	 // In tal caso, inserisco i dati che mi ha inviato
	 // In un array, li passo alla funzione che li aggiunge alla coda
	 $truppe = $_POST['truppa'];

	 $info = $casermaManager->addCaserma($loginManager->user['idVillaggio'],$truppe);

	 if ($info == '')
			redirect("caserma.php");
	 else
	 {
			$_GET['mode'] = 'show';
			$smarty->assign("info",$info);
	 }
}

inizializza();

if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	// Mi faccio tornare l'elenco delle strutture
	$build = $buildManager->getBuildings($loginManager->user['idVillaggio']);
	$research = $researchManager->getResearch($loginManager->user['idVillaggio']);
	$aresearch = $all_researchManager->getResearch($loginManager->user['idAlleanza']);

	elaboraCaserma();
	
	// Mi faccio tornare le truppe presenti nel villaggio
	$vill['troop'] = $troopManager->troopToArray($vill['troop_array']);
	// Collego gli id delle truppe con il relativo nome
	$presenti = array();
	foreach ((array)$vill['troop'] as $id => $quantita)
	{
		 $presenti[$id]['quantita'] = $quantita;
		 $presenti[$id]['nome'] = $casermaManager->dati[$id]['nome'];
	}

	$truppe = array();
	foreach ($casermaManager->dati as $id => $troop)
	{
		$truppe[$id] = $troop;
		$truppe[$id]['requisiti'] = $casermaManager->checkRequisiti($id,$build,$research);
		$truppe[$id]['tempo'] = $casermaManager->getBuildingTime($id,$research);
		$truppe[$id]['addestrabile'] = $casermaManager->getMassimoAddestrabile($id,$research,$aresearch);
	}

	
	// Mostro a video le informazioni
	$smarty->assign("villaggio",$vill);
	$smarty->assign("truppe",$truppe);
	$smarty->assign("presenti",$presenti);

	// Aggiungo le info x il footer
	footer();

	$smarty->display("caserma.tpl");
}
?>
