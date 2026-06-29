<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($loginManager->user['villAlleanza']) redirect("aresearch.php");

// Trovo le informazioni del villaggio
$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);

if ($_GET['mode'] == 'accoda')
{
  // Accodo..
  $result = $researchManager->accoda($loginManager->user['idVillaggio'],$_GET['idRicerca']);
	if ($result != '')
	{
		$reply = array();
		$reply['info'] = $result;
		header('charset=charset=utf-8');
		echo json_encode($reply);
		exit;
	}

	// Segno quale � l'updateNum

	if ($_GET['type'] == 'ajax')
	{
		// Se ho gi� qualcosa in coda, si fa l'update subito
		// Altrimenti si attende 1 po
		if ($loginManager->user['ric_id'] == 0)
		{
			if (!DEBUG_LOCAL)
			{
				$lastUpdateNum = $memcache->get(SERVERNAME.':bot:updateNum');
				// Aspetto per 0.2 secondi ( 0.1 � il ciclo del bot, con 5 cicli da 0.2 dovrei sicuramente rientrarci )
				for ($i = 0; $i < 2; $i++)
				{
					usleep(100000);
					// Se noto che ha gi� aggiornato nel mentre, allora tutto bene
					$updateNum = $memcache->get(SERVERNAME.':bot:updateNum');
					if ($updateNum != $lastUpdateNum)
						break;
				}
				// Se entro i 5 non ha aggiornato.. bah ci sar� qualcosa che nn va
				// nel dubbio ritorno che tanto nn succede nulla
			}
			else
			{
				$cron->check();
				$checkTime = time()+1;
				// Aspetto per 0.2 secondi ( 0.1 � il ciclo del bot, con 5 cicli da 0.2 dovrei sicuramente rientrarci )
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
		}
		$_GET['mode'] = 'update';
	}
}

if ($_GET['mode'] == 'deaccoda')
{
  // Deaccodo..
  $researchManager->deaccoda($loginManager->user['id'],$_GET['id']);
	if ($_GET['type'] == 'ajax')
	{
		// Pulisco la cache, altrimenti
		$_GET['mode'] = 'update';
	}
	else
	{
		redirect("research.php");
		exit;
	}
}

if ($_GET['mode'] == 'ottimizza')
{
  $researchManager->ottimizza((int)$_GET['idRicerca'],(int)$_GET['livello'],$vill);
  if ($_GET['type'] == 'ajax')
	{
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
    $_GET['mode'] = 'update';
	}
	else
	{
	  redirect("research.php");
		exit;
	}
}

if ($_GET['mode'] == 'proporziona')
{
  $researchManager->proporziona((int)$_GET['idRicerca'],(int)$_GET['livello'],$vill);
	if ($_GET['type'] == 'ajax')
	{
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
    $_GET['mode'] = 'update';
	}
	else
	{
	  redirect("research.php");
		exit;
	}
}

if ($_GET['mode'] == 'annulla')
{
  $researchManager->annulla($loginManager->user['id']);  
  redirect("research.php");
}

if ($_GET['mode'] == 'update')
{
	updateAll();
	exit;
}

if (($_GET['mode'] == 'show') || ($_GET['mode'] == ''))
{
	inizializza();

	$tipologia['r_am']['descrizione'] = 'Magia Arcana';
	$tipologia['r_in']['descrizione'] = 'Ingegneria';
	$tipologia['r_ev']['descrizione'] = 'Arti Evasive';
	$tipologia['r_ec']['descrizione'] = 'Economia';
	$tipologia['r_rf']['descrizione'] = 'Addestra fanteria';
	$tipologia['r_rc']['descrizione'] = 'Addestra cavalleria';
	$tipologia['r_af']['descrizione'] = 'Attacco Fanteria';
	$tipologia['r_ac']['descrizione'] = 'Attacco Cavalleria';
	$tipologia['r_df']['descrizione'] = 'Difesa Fanteria';
	$tipologia['r_dc']['descrizione'] = 'Difesa Cavalleria';

	$coda = array();
	$research = array();
	elaboraRicerche();

	$smarty->assign('codaRicerche',$coda);

	$tab = $_COOKIE['tab_r'];
	if ($tab == '')
		$tab = 'r_am';
	if ($_GET['tab_r'] != '')
		$tab = $_GET['tab_r'];

	// Li suddivido per tipologia non grafica
	$ricerche = array();
	foreach ($research as $id => $ric)
		$ricerche[$ric['tipo']][$ric['id']] = $ric;

	$smarty->assign('tab',$tab);

	// Mostro a video le informazioni
	$smarty->assign("villaggio",$vill);
	// Aggiungo gli edifici suddivisi per tipo
	$smarty->assign("research",$ricerche);
	$smarty->assign("tip",$tipologia);

	// Aggiungo le info x il footer
	footer();

  $smarty->display("ricerche.tpl");
}
?>
