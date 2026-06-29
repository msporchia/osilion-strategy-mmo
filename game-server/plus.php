<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");
if ($_SESSION[SERVERNAME]['sitter']) redirect("/");

if ($_GET['mode'] == '')
	$_GET['mode'] = 'show';

if ($_GET['mode'] == 'coupon')
{
	if ((isset($_POST['Invia'])) && ($_POST['coupon'] != ''))
	{
		// Verifico se esiste un coupon con questo codice
		$coup = $db->query("SELECT * FROM ".COUPON." WHERE codice LIKE '".$_POST['coupon']."'",true);
		if ($coup['id'] != '')
		{
			// Verifico se è già stato utilizzato
			$usato = $db->query("SELECT * FROM ".COUPON_USER." WHERE idCoupon = ".(int)$coup['id']." && idUser = ".(int)$loginManager->user['id'],true);
			if ($usato['id'] == '')
			{
				// Bene! Aggiungo i gold e segno che è stato usato
				$db->query("INSERT INTO ".COUPON_USER." SET idCoupon = ".(int)$coup['id']." , idUser = ".(int)$loginManager->user['id'].", date = ".time());
				$db->query("UPDATE ".USERS." SET gold = gold + ".(int)$coup['gold']." WHERE id = ".(int)$loginManager->user['id']);
				$info = 'Grazie al coupon hai ottenuto '.$coup['gold'].' diamanti aggiuntivi!';
			}
			else
				$info = 'Hai già utilizzato questo coupon su questo account, non puoi utilizzarlo altre volte';
		}
		else
			$info = 'Verifica di aver inserito il codice correttamente / Il coupon potrebbe essere scaduto o non valido per questo server';
		
		$_SESSION['info'] = utf8_encode($info);
		redirect('plus.php');
	}
}
if ($_GET['mode'] == 'coda')
{
	$info = $plusManager->addCoda($loginManager->user['id'],$_GET['id']);
	if ($info == '')
	{
		if (isSetID($_GET['id']))
			$info = 'Diamanti scalati: '.PLUS_CODA_PAY.', hai rinnovato '.PLUS_CODA_NUM.' slot nella coda del villaggio per '.PLUS_DAY.' giorni ';
		else
			$info = 'Diamanti scalati: '.PLUS_CODA_PAY.', ora hai '.PLUS_CODA_NUM.' slot in pi&ugrave; nella coda del villaggio per '.PLUS_DAY.' giorni ';
		// Verifico se c'era 1 quest da fare
		if ($loginManager->user['quest'] == Q_PLUSCODA)
			$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$loginManager->user['id']);

	}
	$_SESSION['info'] = $info;
	redirect('plus.php#ingegnere');
}

if ($_GET['mode'] == 'codar')
{
	$info = $plusManager->addCodaR($loginManager->user['id'],$_GET['id']);
	if ($info == '')
	{
		if (isSetID($_GET['id']))
			$info = 'Diamanti scalati: '.PLUS_CODAR_PAY.', hai rinnovato '.PLUS_CODAR_NUM.' slot nella coda delle ricerche per '.PLUS_DAY.' giorni ';
		else
			$info = 'Diamanti scalati: '.PLUS_CODAR_PAY.', ora hai '.PLUS_CODAR_NUM.' slot in più nella coda delle ricerche per '.PLUS_DAY.' giorni ';
	}
	$_SESSION['info'] = utf8_encode($info);
	redirect('plus.php#ricerca');
}

if ($_GET['mode'] == 'codaa')
{
	$info = $plusManager->addCodaA($loginManager->user['id'],$_GET['id']);
	if ($info == '')
	{
		if (isSetID($_GET['id']))
			$info = 'Diamanti scalati: '.PLUS_CODAA_PAY.', hai rinnovato '.PLUS_CODAA_NUM.' slot nella coda degli addestratori per '.PLUS_DAY.' giorni ';
		else
			$info = 'Diamanti scalati: '.PLUS_CODAA_PAY.', ora hai '.PLUS_CODAA_NUM.' slot in più nella coda degli addestratori per '.PLUS_DAY.' giorni ';
	}
	$_SESSION['info'] = utf8_encode($info);
	redirect('plus.php#cavaliere');
}

if ($_GET['mode'] == 'cambioUsername')
{
	$info = $plusManager->cambioUsername($loginManager->user['id'],$_POST['newUsername']);
	if ($info == '')
		$info = utf8_encode('Diamanti scalati: '.PLUS_CAMBIOUSERNAME_PAY.', ora il tuo username è: <b>'.$_POST['newUsername'].'</b> ');
	$_SESSION['info'] = $info;
	redirect('plus.php#generic');
}

if ($_GET['mode'] == 'mercato')
{
	$info = $plusManager->plusMercato($loginManager->user['id'],$_GET['id']);
	if ($info == '')
		$info = 'Diamanti scalati: '.PLUS_MERCATO_PAY.', ora hai '.PLUS_DAY.' giorni di mercato migliorato aggiuntivi ';
	$_SESSION['info'] = $info;
	redirect('plus.php#mercante');
}

if ($_GET['mode'] == 'risorse')
{
	$info = $plusManager->plusRisorse($loginManager->user['id'],$_GET['id']);
	if ($info == '')
		$info = 'Diamanti scalati: '.PLUS_RISORSE_PAY.', ora hai '.PLUS_DAY.' giorni di produzione migliorata aggiuntivi';
	$_SESSION['info'] = $info;
	redirect('plus.php#produzione');
}

if ($_GET['mode'] == 'popolazione')
{
	$info = $plusManager->plusPopolazione($loginManager->user['id'],$_GET['id']);
	if ($info == '')
		$info = 'Diamanti scalati: '.PLUS_POPOLAZIONE_PAY.', ora hai '.PLUS_DAY.' giorni di crescita popolazione migliorata aggiuntivi';
	$_SESSION['info'] = $info;
	redirect('plus.php#popolazione');
}

inizializza();

if ($_GET['mode'] == 'show')
{
	// Estraggo la lista dei plus attivi
	$dayMaxScad = 20;
	$hourInScad = 24*5;
	
	function plus_inScad($plus)
	{
		global $hourInScad;
		$time = $plus['end'];
		if ((($time-time()) < (3600*$hourInScad)) && ($time > time()))
			return true;
		else
			return false;
	}
	function plus_getIco($plus)
	{
		$day = ($plus['end']-time())/(3600*24);
		if ($day > 10) return '10g';
		elseif ($day > 5) return '5g';
		elseif ($day >= 0) return '-1g';
		else	return 'off';
	}
	$maxSca = time()-(3600*24*$dayMaxScad);

	$plusAtt = $db->getData("SELECT * FROM ".PLUS." WHERE end >= ".$maxSca." && idUser = ".(int)$loginManager->user['id']." ORDER BY end DESC");
	$plusA = array();
	foreach ((array)$plusAtt as $id => $plus)
	{
		// Verifico se scade 'a breve'
		$plus['inScad'] = plus_inScad($plus);
		// Verifico se è scaduto
		$plus['scaduto'] = $plus['end'] <= time();
		if ($plus['scaduto']) $plus['numClass'] = 'plus_scad';
		if ($plus['scaduto'] || $plus['inScad']) $plus['timeClass'] = 'plus_inScad';
		// Calcolo che icona deve avere
		$plus['ico'] = plus_getIco($plus);
		$plusA[$plus['tipo']][] = $plus;
	}


	if ($_SESSION['info'] != '')
	{
		$smarty->assign('info',$_SESSION['info']);
		$_SESSION['info'] = '';
	}
	
	// Calcolo il totale per le varie code
	$ing_tot = LIMITE_CODA_STRUTTURE + PLUS_CODA_NUM*$loginManager->user['plus_coda'];
	$ric_tot = LIMITE_CODA_RICERCHE + PLUS_CODAR_NUM*$loginManager->user['plus_codar'];
	$add_tot = LIMITE_CODA_ADDESTRATORI + PLUS_CODA_NUM*$loginManager->user['plus_codaa'];
	// Verifico quanti "+" devo aggiungere
	$ing_piu = $ric_piu = $add_piu = array();
	$piu = array();
	$piu['ico'] = 'piu';
	for ($i = $loginManager->user['plus_coda'];$i < 8; $i++)	$ing_piu[] = $piu;
	for ($i = $loginManager->user['plus_codar'];$i < 6; $i++)	$ric_piu[] = $piu;
	for ($i = $loginManager->user['plus_codaa'];$i < 6; $i++)	$add_piu[] = $piu;
	
	// Assegno i dati delle code
	$smarty->assign('ing_att',$plusA[PLUS_CODA]);
	$smarty->assign('ing_tot',$ing_tot);
	$smarty->assign('ing_piu',$ing_piu);
	$smarty->assign('ric_att',$plusA[PLUS_CODAR]);
	$smarty->assign('ric_tot',$ric_tot);
	$smarty->assign('ric_piu',$ric_piu);
	$smarty->assign('add_att',$plusA[PLUS_CODAA]);
	$smarty->assign('add_tot',$add_tot);
	$smarty->assign('add_piu',$add_piu);
	
	
	
	// Segnalo se sono attivi i vari plus e quando scadono
	$mer_sca = $ris_sca = $pop_sca = array();
	$mer_sca['end'] = $plusA[PLUS_MERCATO][0]['end'];
	$ris_sca['end'] = $plusA[PLUS_RISORSE][0]['end'];
	$pop_sca['end'] = $plusA[PLUS_POPOLAZIONE][0]['end'];
	$mer_sca['ico'] = plus_getIco($mer_sca);
	$ris_sca['ico'] = plus_getIco($ris_sca);
	$pop_sca['ico'] = plus_getIco($pop_sca);
	
	// Verifico se sono in scadenza
	$mer_class = '';
	$ris_class = '';
	$pop_class = '';
	if (plus_inScad($mer_sca))	$mer_class = 'plus_inScad';
	if (plus_inScad($ris_sca))	$ris_class = 'plus_inScad';
	if (plus_inScad($pop_sca))	$pop_class = 'plus_inScad';
	
	// Devo calcolare il tasso attuale del mercato
	$research = $researchManager->getResearchByUser($loginManager->user['id']);
	$tasso = (0.3-$research[15]['livello']*0.027)*100;
	
	
	$smarty->assign('mer_tasso',$tasso);
	$smarty->assign('mer_tassoSc',($tasso-2.7));
	$smarty->assign('mer_att',$loginManager->user['plus_mercato']);
	$smarty->assign('ris_att',$loginManager->user['plus_ris']);
	$smarty->assign('pop_att',$loginManager->user['plus_pop']);
	$smarty->assign('mer_sca',$mer_sca);
	$smarty->assign('ris_sca',$ris_sca);
	$smarty->assign('pop_sca',$pop_sca);
	$smarty->assign('mer_class',$mer_class);
	$smarty->assign('ris_class',$ris_class);
	$smarty->assign('pop_class',$pop_class);
	
	$smarty->assign('player',$mLogin->user);
	$smarty->assign('show',true);
}

// Aggiungo le info x il footer
footer();

$smarty->display("plus.tpl"); ?>
