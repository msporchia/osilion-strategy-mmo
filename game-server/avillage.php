<?php

// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

if (!isset($_GET['mode'])) $_GET['mode'] = '';
if ($_GET['mode'] == 'update')
{
	updateAll();
	exit;
}

if (!$loginManager->user['villAlleanza']) redirect("village.php");


// Trovo le informazioni del villaggio
$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
if ($vill['idAlleanza'] <= 0)
	redirect("village.php");

// Verifico se ho i permessi di editare
$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
$permessi = false;
$ruolo = $db->query($sql,true);
if (($ruolo['fondatore'] == 1) || ($ruolo['villaggi'] == 1))
	$permessi = true;


if ($_GET['mode'] == 'accoda')
{
	if (!$permessi)
		exit;

	// Accodo..
	$result = $all_buildManager->accoda($loginManager->user['idVillaggio'],$_GET['idStruttura'],$_GET['x'],$_GET['y']);
	if ($result != '')
	{
		$reply = array();
		$reply['info'] = $result;
		header('charset=utf-8');
		echo json_encode($reply);
		exit;
	}

	// Segno quale è l'updateNum

	if ($_GET['type'] == 'ajax')
	{
		// Se ho già qualcosa in coda, si fa l'update subito
		// Altrimenti si attende 1 po
		if ($vill['stru_id'] == 0)
		{
			if (!DEBUG_LOCAL)
			{
				$lastUpdateNum = $memcache->get(SERVERNAME.':bot:updateNum');
				// Aspetto per 0.2 secondi ( 0.1 è il ciclo del bot, con 5 cicli da 0.2 dovrei sicuramente rientrarci )
				for ($i = 0; $i < 2; $i++)
				{
					usleep(100000);
					// Se noto che ha già aggiornato nel mentre, allora tutto bene
					$updateNum = $memcache->get(SERVERNAME.':bot:updateNum');
					if ($updateNum != $lastUpdateNum)
						break;
				}
				// Se entro i 5 non ha aggiornato.. bah ci sarà qualcosa che nn va
				// nel dubbio ritorno che tanto nn succede nulla
			}
			else
			{
				$cron->check();
				$checkTime = time()+1;
				// Aspetto per 0.2 secondi ( 0.1 è il ciclo del bot, con 5 cicli da 0.2 dovrei sicuramente rientrarci )
				for ($i = 0; $i < 10; $i++)
				{
					usleep(100000);
					if (time() >= $checkTime)
					{
						$cron->check();
						break;
					}
				}
			}

			// Aggiorno le informazioni sul villaggio
			$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
		}
		updateAll();
		exit;
	}
	else
	{

		$smarty->assign("info",$result);
		// Torno alla pagina x mostrare il villaggio
		// Redirect
		if ($result == "")
		{
			redirect("avillage.php?tab=".$_GET['tab']);
			exit;
		}
		else
			$_GET['mode'] = 'show';
	}
}

if ($_GET['mode'] == 'deaccoda')
{
	if (!$permessi)
		exit;

  // Deaccodo..
  $all_buildManager->deaccoda($loginManager->user['idVillaggio'],$_GET['id']);

	if ($_GET['type'] == 'ajax')
	{
		updateAll();
		exit;
	}
	else
	{
		redirect("avillage.php?tab=".$_GET['tab']);
		exit;
	}
}



if ($_GET['mode'] == 'ripara')
{
	if (!$permessi)
		exit;

   // Riparo..
   $result = $all_buildManager->ripara($loginManager->user['idVillaggio'],$_GET['idStruttura']);

   if ($_GET['type'] == 'ajax')
      exit;

   $smarty->assign("info",$result);
   // Torno alla pagina x mostrare il villaggio

   // Redirect
   if ($_GET['tab'] != 'info')
      if ($result == '')
         redirect("avillage.php?tab=".$_GET['tab']);
      else
         $_GET['mode'] = 'show';
   else
   {
      $smarty->assign("info",$result);
      $smarty->assign("frame",true);
      $smarty->display("ajax.tpl");
      exit;
   }
}

if ($_GET['mode'] == 'annullaStruttura')
{
	if (!$permessi)
		exit;

	$all_buildManager->annullaStruttura($_GET['idVill'],$loginManager->user['idAlleanza']);
	redirect("avillage.php");
	exit;
}

if (($_GET['mode'] == 'show') || ($_GET['mode'] == ''))
{
	inizializza();

	// Riempio Build con tutte le strutture che esistono

	$coda = array();
	$build = array();
	$strutture = array();
	elaboraAEdifici();

	$smarty->assign('codaStrutture',$coda);
	$smarty->assign('permessi',$permessi);


	$tab = $_COOKIE['tab_a'];
	if ($tab == '')
		$tab = 't_gv';
	if ($_GET['tab'] != '')
		$tab = $_GET['tab'];

	if ($tab == 't_gv')
	{
		$smarty->assign('modoGrafico',true);
		$smarty->assign('showAVill',true);

		// Li suddivido per tipologia grafica
		foreach ($build as $id => $stru)
		{
			if ($stru['tipoG'] != '')
				$strutture[$stru['tipoG']][$stru['id']] = $stru;
		}
	}
	else
	{
		// Li suddivido per tipologia non grafica
		foreach ($build as $id => $stru)
			$strutture[$stru['tipo']][$stru['id']] = $stru;
	}

	$smarty->assign('tab',$tab);


	// Mostro a video le informazioni
	$smarty->assign("villaggio",$vill);
	// Aggiungo gli edifici suddivisi per tipo
	$smarty->assign("strutture",$strutture);
	$smarty->assign("build",$build);
	$smarty->assign("tip",$tipologia);
	//printr($strutture);
	// Aggiungo le info x il footer
	footer();
	$smarty->display("avillaggio.tpl");
}
?>
