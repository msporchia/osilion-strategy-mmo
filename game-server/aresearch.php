<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

// Verifico se sono in una qualche alleanza
if ($loginManager->user['idAlleanza'] <= 0)
{
	redirect("village.php");
	exit;
}

if ($_GET['mode'] == 'accoda')
{
  // Accodo..
 	// Vedo se ho i permessi per farlo
	$ruolo = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE id = ".(int)$loginManager->user['idRuolo'],true);
	if (($ruolo['ricerche'] == 1) || ($ruolo['fondatore'] == 1))
	{
		$result = $all_researchManager->accoda($loginManager->user['idAlleanza'],$_GET['idRicerca']);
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
			if ($loginManager->user['ric_id'] == 0)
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
			}
			$_GET['mode'] = 'update';
		}
	}
	else
		$_GET['mode'] = 'update';
}
if ($_GET['mode'] == 'deaccoda')
{
	// Vedo se ho i permessi per farlo
	$ruolo = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE id = ".(int)$loginManager->user['idRuolo'],true);
	if (($ruolo['ricerche'] == 1) || ($ruolo['fondatore'] == 1))
	{
		// Deaccodo..
		$all_researchManager->deaccoda($loginManager->user['idAlleanza'],$_GET['id']);
		if ($_GET['type'] == 'ajax')
		{
			// Pulisco la cache, altrimenti
			$_GET['mode'] = 'update';
		}
		else
		{
			redirect("aresearch.php");
			exit;
		}
	}
	else
		$_GET['mode'] = 'update';

}


if ($_GET['mode'] == 'update')
{
	updateAll();
	exit;
}

if (($_GET['mode'] == 'show') || ($_GET['mode'] == ''))
{
	inizializza();

	$tipologia['r_bu']['descrizione'] = 'Burocratico';


	$coda = array();
	$research = array();
	elaboraARicerche();

	$smarty->assign('codaRicerche',$coda);

	$tab = $_COOKIE['tab_ar'];
	if ($tab == '')
		$tab = 'r_bu';
	if ($_GET['tab_ar'] != '')
		$tab = $_GET['tab_ar'];

	// Li suddivido per tipologia non grafica
	$ricerche = array();
	foreach ($research as $id => $ric)
		$ricerche[$ric['tipo']][$ric['id']] = $ric;

	$smarty->assign('tab',$tab);

	// Aggiungo gli edifici suddivisi per tipo
	$smarty->assign("research",$ricerche);
	$smarty->assign("tip",$tipologia);

	// Aggiungo le info x il footer
	footer();

  $smarty->display("aricerche.tpl");
}
?>
