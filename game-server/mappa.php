<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

if ($_GET['mode'] == 'ajax')
{
	if ($_GET['mapMode'] == 'big')
	{
		$mappa->showMap($_GET['x'],$_GET['y'],22);
		$smarty->assign('big',true);
	}
	else
		$mappa->showMap($_GET['x'],$_GET['y']);
	$smarty->assign("mappa",true);
	$smarty->display("ajax.tpl");
	exit;
}
if ($_GET['mode'] == 'json')
{
	header('charset=utf-8');
	$mapInfo = $mappa->showMap($_GET['x'],$_GET['y'],6,false);
	echo json_encode($mapInfo);
	exit;
}


if ($_GET['mode'] == 'fonda')
{
	 echo "Colore:".$mappa->isFondable($_GET['x'],$_GET['y'])."<br>";
	 $im = @imagecreatefromjpeg("image/mappa/mappa.jpg");
 $color = imagecolorallocate( $im, 100, 100, 100);
 imagefilledrectangle( $im, $_GET['x']-2, $_GET['y']-2,$_GET['x']+2, $_GET['y']+2, $colore );
	 imagegif($im,"image/prova.gif");
	 echo "<img src='image/prova.gif'>";
}

inizializza();

if (($_GET['mode'] == '') || ($_GET['mode'] == 'show'))
{
	if (($_GET['x'] == '') || ($_GET['y'] == ''))
	{
		// Ottengo le info sul villaggio
		$vill = $db->query("SELECT x,y FROM ".VILLAGE." WHERE id = '".(int)$loginManager->user['idVillaggio']."'",true);
		$_GET['y'] = $vill['y'];
		$_GET['x'] = $vill['x'];
	}

	$mapInfo = $mappa->showMap($_GET['x'],$_GET['y']);
	$smarty->assign('mapInfo',json_encode($mapInfo));
	// Aggiungo le info x il footer
	footer();

	$smarty->display("mappa.tpl");
}

if ($_GET['mode'] == 'big')
{
	 if (($_GET['x'] == '') || ($_GET['y'] == ''))
	 {
			// Ottengo le info sul villaggio
			$vill = $db->query("SELECT x,y FROM ".VILLAGE." WHERE id = '".(int)$loginManager->user['idVillaggio']."'",true);
			$_GET['y'] = $vill['y'];
			$_GET['x'] = $vill['x'];
	 }

	$smarty->assign('big',true);
	$mappa->showMap($_GET['x'],$_GET['y'],22);

	 // Aggiungo le info x il footer
	 footer();

	 $smarty->display("mappa.tpl");
}
?>
