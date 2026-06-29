<?php

// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged())
{
   redirect("login.php");
   exit;
}

if (!isset($_GET['mode']))
   $_GET['mode'] = '';

// Trovo le informazioni del villaggio
$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
if ($vill['idAlleanza'] > 0)
	redirect("avillage.php");


if ($_GET['mode'] == 'accoda')
{
	// Accodo..
	$result = $buildManager->accoda($loginManager->user['idVillaggio'],$_GET['idStruttura'],$_GET['x'],$_GET['y']);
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
		if ($vill['stru_id'] == 0)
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

			// Aggiorno le informazioni sul villaggio
			$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
		}
		$_GET['mode'] = 'update';
	}
	else
	{

		$smarty->assign("info",$result);
		// Torno alla pagina x mostrare il villaggio
		// Redirect
		if ($result == "")
		{
			redirect("village.php?tab=".$_GET['tab']);
			exit;
		}
		else
			$_GET['mode'] = 'show';
	}
}

if ($_GET['mode'] == 'deaccoda')
{
  // Deaccodo..
  $buildManager->deaccoda($loginManager->user['idVillaggio'],$_GET['id']);

	if ($_GET['type'] == 'ajax')
	{
		// Pulisco la cache, altrimenti
		$_GET['mode'] = 'update';
	}
	else
	{
		redirect("village.php?tab=".$_GET['tab']);
		exit;
	}
}

if ($_GET['mode'] == 'ottimizza')
{
  $buildManager->ottimizza((int)$_GET['idStruttura'],(int)$_GET['livello'],$vill);
  if ($_GET['type'] == 'ajax')
	{
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
    $_GET['mode'] = 'update';
	}
	else
	{
	  redirect("village.php?tab=".$_GET['tab']);
		exit;
	}
}

if ($_GET['mode'] == 'proporziona')
{
  $buildManager->proporziona((int)$_GET['idStruttura'],(int)$_GET['livello'],$vill);
  if ($_GET['type'] == 'ajax')
	{
		$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = '".$loginManager->user['idVillaggio']."'",true);
    $_GET['mode'] = 'update';
	}
	else
	{
	  redirect("village.php?tab=".$_GET['tab']);
		exit;
	}
}

if ($_GET['mode'] == 'update')
{
	updateAll();
	exit;
}

if ($_GET['mode'] == 'ripara')
{
   // Riparo..
   $result = $buildManager->ripara($loginManager->user['idVillaggio'],$_GET['idStruttura']);

   if ($_GET['type'] == 'ajax')
      exit;

   $smarty->assign("info",$result);
   // Torno alla pagina x mostrare il villaggio

   // Redirect
   if ($_GET['tab'] != 'info')
      if ($result == '')
         redirect("village.php?tab=".$_GET['tab']);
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
	$buildManager->annullaStruttura($_GET['idVill'],$loginManager->user['id']);
	redirect("village.php");
	exit;
}

if (($_GET['mode'] == 'show') || ($_GET['mode'] == ''))
{
	inizializza();

	// Riempio Build con tutte le strutture che esistono


	$tipologia['t_a']['descrizione'] = 'Strutture Produttive per l\'argilla';
	$tipologia['t_l']['descrizione'] = 'Strutture Produttive per la legna';
	$tipologia['t_f']['descrizione'] = 'Strutture Produttive per il ferro';
	$tipologia['t_p']['descrizione'] = 'Strutture Produttive per la pietra';
	$tipologia['t_c']['descrizione'] = 'Strutture Varie';
	$tipologia['t_m']['descrizione'] = 'Strutture a Scopo Militare';
	$tipologia['t_r']['descrizione'] = 'Strutture a Scopo Scientifico';
	$tipologia['t_d']['descrizione'] = 'Strutture a Scopo Difensivo';


	$coda = array();
	$build = array();
	$strutture = array();
	elaboraEdifici();

	$smarty->assign('codaStrutture',$coda);


	$tab = $_COOKIE['tab'];
	if ($tab == '')
		$tab = 't_gr';
	if ($_GET['tab'] != '')
		$tab = $_GET['tab'];
	if (($tab == 't_gv') || ($tab == 't_gr'))
	{
		$smarty->assign('modoGrafico',true);
		$smarty->assign('showVill',true);

		// Li suddivido per tipologia grafica
		foreach ($build as $id => $stru)
			if ($stru['tipoG'] != '')
				$strutture[$stru['tipoG']][$stru['id']] = $stru;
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

	$smarty->display("villaggio.tpl");
}
if ($_GET['mode'] == 'test')
{
	 $loginManager->invalidateByVill(127);
}
?>
