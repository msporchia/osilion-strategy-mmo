<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

head();

include('include/transazione.php');
include('include/paypal.php');
include('include/mailer.php');

// Creo una nuova transazione
$transazione = new Transazione(TRANSAZIONI);
$transazione->onAnnulla = 'annullaTransazione';
$transazione->checkExpir();

$paypal = new PayPal();
$paypal->test = false;
$paypal->seller_test = 'sell___1268668432_biz@gmail.com';
$paypal->seller = '3R4E5JR6CLXDU';

if ($_GET['mode'] == 'pay')
{
  if (!$masterLogin->isLogged())  redirect('/');
	$trans = array();
  $trans['mode'] = 'gold';
  $trans['prezzo'] = '';

  foreach ((array)$listaGold as $gold)
    if ($gold['id'] == $_GET['type'])
    {
      $trans['prezzo'] = $gold['prezzo'];
      $paypal->setItem($gold['nome'],$trans['prezzo']);
    }
    
  // se nn ho trovato il pacchetto che dice c'è qualcosa che nn va
	if ($trans['prezzo'] == '')
  {
    redirect('/acquista.html');
  }
	
  $trans['idPacchetto'] = $_GET['type'];
  $trans['idUser'] = $masterLogin->user['id'];
  
	$tr = array();
  $tr['idUtente'] = $trans['idUser'];
  $tr['dati'] = $transazione->serialize($trans);
  $idTr = $transazione->nuovaTransazione($tr);
  $paypal->addField('custom',$idTr);
	$paypal->setReturnUrl();
  
  // Creo un pagamento con paypal
  $hid = $paypal->getHiddenData();
	$smarty->assign('hidden_field',$paypal->getHiddenData());
  $smarty->assign('paypalurl',$paypal->getPayPalUrl());
	$smarty->assign('paypal',true);
}
elseif ($_GET['mode'] == 'ipn')
{
	$paypal->validateIpn('ipn_ok','ipn_error');
	exit;
}
elseif ($_GET['mode'] == 'testipn')
{
	$reply = array();
	$reply['test'] = true;
	$reply['custom'] = $_GET['id'];
	ipn_ok($reply);
	exit;
}
elseif ($_GET['mode'] == 'annulla')
{
  redirect('acquista.html');
}
elseif ($_GET['mode'] == 'conferma')
{
  $trans = $transazione->getTransazione($_GET['cm']);
  if ($trans['stato'] == 'Conclusa')
  {
    $smarty->assign('trans',$trans);
    $smarty->assign('payConfirm',true);
    // Ora devo vedere che tipo di transazione è
    if ($trans['dati']['mode'] == 'gold')
    {
      $newGold = 0;
			if ($trans['dati']['idPacchetto'] == PACC_GOLD_1_ID) $newGold = PACC_GOLD_1_QUANTITA;
			elseif ($trans['dati']['idPacchetto'] == PACC_GOLD_2_ID) $newGold = PACC_GOLD_2_QUANTITA;
			  foreach ((array)$listaGold as $gold)
          if ($gold['id'] == $trans['dati']['idPacchetto'])
          {
            $newGold = $gold['quantita'];
          }
      $smarty->assign('newGold',$newGold);
    }
    else
      $smarty->assign('unknown',true);
  }
  else
    $smarty->assign('payWait',true);
}
function ipn_ok($reply)
{
	global $transazione;
	global $db;
  global $listaGold;
  global $smarty;

	$mailer = new Mailer();
	$testo = print_r($reply,true);
	$mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: IPN OK',$testo,'',MAIL_SORGENTE_NAME);
	// Confermo la transazione
	$trans = $transazione->conferma(array(),$reply['custom'],$reply['test']);
	if ($trans != 'Error')
	{
		// Estraggo i dati da questa transazione
		$trans['dati'] = $transazione->unserialize($trans['dati']);
		// Verifico il banner
		if ($trans['dati']['mode'] == 'gold')
		{
			$newGold = 0;
			if ($trans['dati']['idPacchetto'] == PACC_GOLD_1_ID) $newGold = PACC_GOLD_1_QUANTITA;
			elseif ($trans['dati']['idPacchetto'] == PACC_GOLD_2_ID) $newGold = PACC_GOLD_2_QUANTITA;
			  foreach ((array)$listaGold as $gold)
          if ($gold['id'] == $trans['dati']['idPacchetto'])
          {
            $newGold = $gold['quantita'];
          }
      
      if ($newGold <= 0)
      {
        $testo .= "\n\n<br><br>"."UPDATE ".PLAYERS." SET gold = gold + ".$newGold." WHERE id = ".(int)$trans['dati']['idUser'];
        $testo .= "\n\n<br><br>".print_r($trans,true);
        $testo .= print_r($reply,true);
        $mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: IPN TARGET OK - 0 GOLD?',$testo,'',MAIL_SORGENTE_NAME);   
     
        // Invio una mail all'utente segnalando la cosa
        
      }
      else
      {
        // Aggiungo i gold all'utente
        $db->query("UPDATE ".PLAYERS." SET gold = gold + ".$newGold." WHERE id = ".(int)$trans['dati']['idUser']);
        
        $testo .= "\n\n<br><br>"."UPDATE ".PLAYERS." SET gold = gold + ".$newGold." WHERE id = ".(int)$trans['dati']['idUser'];
        $testo .= "\n\n<br><br>".print_r($trans,true);
        $testo .= print_r($reply,true);
        $mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: IPN TARGET OK',$testo,'',MAIL_SORGENTE_NAME);       
        
        // Estraggo l'e-mail dell'utente
        $mail = $db->query("SELECT * FROM ".PLAYERS." WHERE id = ".(int)$trans['dati']['idUser'],true);
        $smarty->clear_all_assign();
        $smarty->assign('user',$mail);
        $smarty->assign('newGold',$newGold);
        $smarty->assign('transazione',true);
        $html = $smarty->fetch('mail.tpl');
        $mailer->invia(MAIL_SORGENTE,$mail['email'],'Conferma Transazione',$html,'',MAIL_SORGENTE_NAME);
        
      }
      
      

		}
		else
		{
			$testo .= print_r($trans,true);
			$testo .= print_r($reply,true);
			$mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: IPN TARGET NOT FOUND ',$testo);
		}
	}
	else
		$mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: TRANS DUPLICATE ',print_r($trans,true));
}
function ipn_error($reply,$response)
{
	$mailer = new Mailer();
	$testo = 'IPN ERROR: <br><br>'.print_r($reply,true);
	$mailer->invia(MAIL_SORGENTE,'sporchiamarco@gmail.com','Osilion.com :: IPN ERROR :: '.$response,$testo);
}

// Mostro la pagina di presentazione
$smarty->display("pagamento.tpl");
?>
