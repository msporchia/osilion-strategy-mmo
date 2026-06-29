<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if ($_POST['idVill'] != '')
	$_GET['idVill'] = $_POST['idVill'];

if (isset($_POST['modifica']))
{
	$troop['troop'] = $_POST['troop'];
	$troopManager->aggiornaTruppe($troop,$_POST['idVill']);
}

if (!isset($_GET['idVill']) && !isset($_GET['nome']))
{
	$smarty->assign("cerca",true);
}
else
{
	$sql = "SELECT * FROM ".VILLAGE." WHERE nome LIKE '%".$_GET['idVill']."%'";
	if ($_GET['nome'] != '')
		$sql = "SELECT * FROM ".VILLAGE." WHERE nome LIKE '%".$_GET['nome']."%'";

	// Estraggo i dati del villaggio
	$vill = $db->query($sql,true);

	// Mi faccio tornare le truppe presenti nel villaggio
	$vill['troop'] = $troopManager->troopToArray($vill['troop_array']);
	// Collego gli id delle truppe con il relativo nome
	$presenti = array();
	foreach ((array)$vill['troop'] as $id => $quantita)
	{
		 $presenti[$id]['id'] = $id;
		 $presenti[$id]['quantita'] = $quantita;
		 $presenti[$id]['nome'] = $casermaManager->dati[$id]['nome'];
		 $presenti[$id]['immagine'] = $casermaManager->dati[$id]['immagine'];
	}

	$smarty->assign("presenti",$presenti);
	$smarty->assign("idVill",$vill['id']);
}

$smarty->display("troop.tpl");
?>
