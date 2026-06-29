<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente &egrave loggato
if (!$loginManager->isLogged()) redirect("login.php");

inizializza();

function updateAllyNum($idAlly)
{
	global $db;

	// Conto quanti sono i player di questa alleanza
	$num = $db->query("SELECT COUNT(*) as num FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly,true);
	$db->query("UPDATE ".ALLEANZE." SET player = ".(int)$num['num']." WHERE id = ".(int)$idAlly);
}

if ($_SESSION['info'] != '')
{
	$smarty->assign('info',$_SESSION['info']);
	$_SESSION['info'] = '';
}

if ($_GET['mode'] == 'accetta')
{
	// Se ho gi� 1 alleanza, mi porto a quella pagina
	if ($loginManager->user['idAlleanza'] != 0)
	{
		redirect("alleanze.php?mode=detail&id=".$loginManager->user['idAlleanza']);
		exit;
	}

	// Verifico se ho veramente l'invito
	$sql = "SELECT * FROM ".ALL_INVITI." ";
	$sql .= " WHERE idAlleanza = ".(int)$_GET['id'];
	$sql .= " && idUser = ".(int)$loginManager->user['id'];
	$invito = $db->query($sql,true);
	if ($invito['id'] != '')
	{
		// Ho veramente l'invito! roba da non credere..
		// Verifico se c'� posto in alleanza
		$num = $db->query("SELECT COUNT(*) as num FROM ".USERS." WHERE idAlleanza = ".(int)$_GET['id'],true);
		$ric = $all_researchManager->getResearch($_GET['id']);
		$act = $num['num'];
		$max = ALL_POSTI_BASE+$ric[1]['livello']*ALL_POSTI_PER_LIVELLO;
		if ($num['num'] < $max)
		{
			// Ho l'invito.. c'� posto in alleanza.. grande festa!
			// Elimino l'invito e mi piazzo in ally
			$db->query("DELETE FROM ".ALL_INVITI." WHERE idAlleanza = ".(int)$_GET['id']." && idUser = ".(int)$loginManager->user['id']);

			// Cerco quale � il ruolo di default
			$ruoloDef = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE idAlleanza = ".(int)$_GET['id']." && iniziale = 1",true);
			// Setto anche che � come se nn avessi donato 1 ciuffolo
			$db->query("UPDATE ".USERS." SET idRuolo = ".(int)$ruoloDef['id'].", idAlleanza = ".(int)$_GET['id'].",d_gibli = 0,d_argilla = 0,d_ferro = 0,d_pietra = 0,d_legno = 0 WHERE id = ".(int)$loginManager->user['id']);
			updateAllyNum($_GET['id']);

			redirect("alleanze.php?mode=detail&id=".$_GET['id']);
		}
		else
		{
			$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$_GET['id'],true);
			$smarty->assign('info',utf8_encode('L\' alleanza '.$ally['nome'].' non pu� accettare altri giocatori finche non alza la ricerca "'.$ric[1]['nome'].'" ('.$act.'/'.$max.') '));
		}

	}
}
if ($_GET['mode'] == 'rifiuta')
{
	// Se ho gi� 1 alleanza, mi porto a quella pagina
	if ($loginManager->user['idAlleanza'] != 0)
	{
		redirect("alleanze.php");
		exit;
	}

	// Verifico se ho veramente l'invito
	$sql = "SELECT * FROM ".ALL_INVITI." ";
	$sql .= " WHERE idAlleanza = ".(int)$_GET['id'];
	$sql .= " && idUser = ".(int)$loginManager->user['id'];
	$invito = $db->query($sql,true);
	if ($invito['id'] != '')
	{
		// Ho veramente l'invito! roba da non credere..
		// Elimino l'invito
		$db->query("DELETE FROM ".ALL_INVITI." WHERE idAlleanza = ".(int)$_GET['id']." && idUser = ".(int)$loginManager->user['id']);
	}
	redirect("alleanze.php");
}

if ($_GET['mode'] == 'create')
{
	$info = '';
	if (isset($_POST['nome']))
	{
		if ($_POST['nome'] == '')
			$info = "Inserisci il nome dell'alleanza";

		if ($info == '')
			if (!preg_match('/^[a-z\d_]{3,10}$/i', $_POST['nome']))
				$info = utf8_encode('Il nome non pu� contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_"<br> deve essere lungo almeno 3 caratteri, massimo 10');


		if ($info == '')
		{
			// Verifico che non ne esista un altra simile
			$sql = "SELECT * FROM ".ALLEANZE." WHERE nome LIKE '".$_POST['nome']."' ";
			$all = $db->query($sql,true);
			if ($all['nome'] == '')
			{
				// Creo l'alleanza
				$sql = "INSERT INTO ".ALLEANZE." SET nome = '".$_POST['nome']."', player = 1 ";
				$db->query($sql);
				$idAlly = $db->getLastId(ALLEANZE);

				// Creo il ruolo fondatore
				$sql = "INSERT INTO ".ALL_RUOLI." SET ruolo = 'Fondatore', idAlleanza = '".$idAlly."'";
				$sql .= ", fondatore = 1, poteri = 1, gibli = 1, diplomazia = 1, circolari = 1, espelli = 1, invita = 1 ";
				$db->query($sql);
				$idRuolo = $db->getLastId(ALL_RUOLI);

				// Creo il ruolo di defualt
				$sql = "INSERT INTO ".ALL_RUOLI." SET ruolo = 'Giocatore', idAlleanza = '".$idAlly."'";
				$sql .= ", iniziale = 1 ";
				$db->query($sql);

				// Aggiorno i dati per il creatore
				$sql = "UPDATE ".USERS." SET idAlleanza = ".$idAlly.", idRuolo = ".$idRuolo." ";
				$sql .= " WHERE id = ".(int)$loginManager->user['id'];
				$db->query($sql);

				// Creo il forum per l'alleanza
				$sql = "INSERT INTO ".FORUM." SET nome = 'Circolare', idAlleanza = ".$idAlly." , def = 1 ";
				$db->query($sql);

				redirect('alleanze.php?mode=detail&id='.$idAlly);
			}
			else
				$info = utf8_encode("L'alleanza ".$_POST['nome']." esiste gi� ");
		}
		$smarty->assign('info',$info);
	}
	$_GET['mode'] = '';
}
if ($_GET['mode'] == 'detail')
{
	// Ottengo i dati sull'ally
	$sql = "SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$_GET['id'];
	$ally = $db->query($sql,true);
	if ($ally['id'] == '') redirect('/alleanze.php');
		
	$ally['descrizione'] = Mess::encode($ally['descrizione']);

	if ($ally['polvere_lastUpdate'] > 0)
		$ally['polvere'] += ($ally['prod_polvere']*(time() - $ally['polvere_lastUpdate']))/3600;
  if ($ally['polvere'] > MAX_POLVERE)	$ally['polvere'] = MAX_POLVERE;

	$smarty->assign('alleanza',$ally);

	// Ottengo tutti i player dell'ally con i rispettivi ruoli
	$sql = "SELECT ".USERS.".* , ".ALL_RUOLI.".* , ".USERS.".id as idUser ";
	$sql .= " FROM ".USERS." JOIN ".ALL_RUOLI." ON ".USERS.".idRuolo = ".ALL_RUOLI.".id ";
	$sql .= " WHERE ".USERS.".idAlleanza = ".(int)$_GET['id']." ORDER BY ".USERS.".punti DESC";
	$player = $db->getData($sql);

	// Verifico se faccio parte dell'alleanza
	if ($loginManager->user['idAlleanza'] == $_GET['id'])
	{

		$smarty->assign('inAlly',true);

		// Verifico che ruolo ho
		$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
		$ruolo = $db->query($sql,true);
		if ($ruolo['fondatore'] == 1)
		{
			$ruolo['poteri'] = 1;
			$ruolo['invita'] = 1;
			$ruolo['diplomazia'] = 1;
			$ruolo['gibli'] = 1;
			$ruolo['descrizione'] = 1;
			$ruolo['ricerche'] = 1;
			$ruolo['espelli'] = 1;
			$ruolo['pallini'] = 1;
		  $ruolo['forum'] = 1;
    }
		$smarty->assign('pot',$ruolo);

		if (($ruolo['poteri'] == 1) || ($ruolo['fondatore'] == 1) || ($ruolo['espelli'] == 1))
		{
			$smarty->assign('azioni',true);
			foreach ($player as $id => $play)
			{
				if (($play['espelli'] == 0) && ($play['fondatore'] == 0) &&
						(($ruolo['fondatore'] == 1) || ($ruolo['espelli'] == 1)))
					$player[$id]['espulsione'] = 1;
				if (($play['poteri'] == 0) && ($play['fondatore'] == 0) && ($ruolo['poteri'] == 1))
					$player[$id]['cambiaRuolo'] = 1;
				if (($ruolo['fondatore'] == 1) && ($play['fondatore'] == 0))
					$player[$id]['cambiaRuolo'] = 1;
			}
		}
		if ($ruolo['pallini'] == 1)
		{
			$smarty->assign('pallini',true);
			$sql = "SELECT ".USERS.".id , MAX(".SESSION.".time) as time ";
			$sql .= " FROM ".SESSION." JOIN ".USERS." ON ".SESSION.".idUser = ".USERS.".id ";
			$sql .= " WHERE ".USERS.".idAlleanza = ".$loginManager->user['idAlleanza'];
			$sql .= " GROUP BY ".USERS.".id ";
			$sess = $db->getData($sql);

			// Estraggo anche i log dei sitter
			$sql = "SELECT ".USERS.".id , MAX(".SITTER.".lastLogin) as lastLogin ";
			$sql .= " FROM ".SITTER." JOIN ".USERS." ON ".SITTER.".idUser = ".USERS.".id ";
			$sql .= " WHERE ".USERS.".idAlleanza = ".$loginManager->user['idAlleanza'];
			$sql .= " GROUP BY ".USERS.".id ";
			$sitt = $db->getData($sql);
			
			// Scorro tutti i player e compilo
			foreach ($player as $id => $play)
			{
				// Verifico se � online
				$time = '';
				foreach ((array)$sess as $ses)
					if ($ses['id'] == $play['idUser'])
					{
						$time = time();
						break;
					}

				if ($time == '')
				{
					foreach ((array)$sitt as $sit)
						if ($sit['id'] == $play['idUser'])
						{
							$time = $sit['lastLogin'];
							break;
						}
				}
				if ($play['lastLogin'] > $time) $time = $play['lastLogin'];
				
				$diff = (time()-$time)/60;
				if ($diff <= 2) $col = '0h';
				elseif ($diff <= 60) $col = '1h';
				elseif ($diff <= (60*4)) $col = '4h';
				elseif ($diff <= (60*12)) $col = '12h';
				elseif ($diff <= (60*24)) $col = '24h';
				elseif ($diff <= (60*48)) $col = '48h';
				elseif ($diff <= (60*120)) $col = '5d';
				else $col = '+5d';
				
				$player[$id]['col'] = $col;
			}			
		}

	}
	$smarty->assign('player',$player);

	// Ottengo le info sui patti dell'ally
	$pattiDB = $db->getData("SELECT * FROM ".ALL_DIPLOMAZIA." WHERE idAlleanza1 = ".(int)$_GET['id']." || idAlleanza2 = ".(int)$_GET['id']);
	$patti = array();
	foreach ((array)$pattiDB as $patto)
	{
		$idAll = '';
		if ($patto['idAlleanza1'] == $_GET['id'])
		{
			$idAll = $patto['idAlleanza2'];
		}
		else
			$idAll = $patto['idAlleanza1'];
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAll,true);
		$patto['alleanza'] = $all['nome'];
		$patto['idAlleanza'] = $all['id'];

		if ($patto['tipo'] == 'guerra')
		{
			$patto['tipo'] = 'Guerra';
			$patti[] = $patto;
		}
		elseif ($patto['tipo'] == 'alleanza')
		{
			$patto['tipo'] = 'Alleanza';
			$patti[] = $patto;
		}
		elseif ($patto['tipo'] == 'pnb')
		{
			$patto['tipo'] = 'PNB';
			$patti[] = $patto;
		}
	}
	$smarty->assign('patti',$patti);
	$smarty->assign('detail',true);
}


if ($_GET['mode'] == 'lascia')
{
	if (isset($_POST['Lascia']))
	{
		$idAlly = $loginManager->user['idAlleanza'];
		$idRuolo = $loginManager->user['idRuolo'];

		// Lascio l'alleanza
		$sql = " UPDATE ".USERS." SET idAlleanza = 0, idRuolo = 0 ";
		$sql .= " WHERE id = ".(int)$loginManager->user['id'];
		$db->query($sql);
		updateAllyNum($idAlly);

		$deleteAlly = false;

		// Verifico se ci sono altri player nell'alleanza
		$player = $db->query("SELECT id FROM ".USERS." WHERE idAlleanza = ".(int)$idAlly." LIMIT 0,1",true);
		if ($player['id'] == '') deleteAlly($idAlly);

		// Verifico se il ruolo era quello di fondatore ( in caso devo passare il potere )
		$ruolo = $db->query("SELECT fondatore FROM ".ALL_RUOLI." WHERE id = ".(int)$idRuolo,true);
		
		// Devo anche richiamare i rinforzi, cancellare le notifiche per i msg alleanza etc
		// E se sono fondatore, passare il potere
		lasciaAlly($loginManager->user['id'],$idAlly,($ruolo['fondatore'] == '1'));
		
		redirect("alleanze.php");
	}
	$smarty->assign('idAlleanza',$loginManager->user['idAlleanza']);
	$smarty->assign('lascia',true);

}

if ($_GET['mode'] == 'invita')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1)
			|| ($ruolo['invita'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	if (isset($_POST['username']))
	{
		// Verifico se l'utente esiste
		$user = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '".$_POST['username']."' ",true);
		if ($user['id'] == '')
			$smarty->assign('info',"Il player ".$_POST['username']." non esiste");
		else
		{
			// Verifico se non � gi� inviatato
			$invit = $db->query("SELECT * FROM ".ALL_INVITI." WHERE idUser = ".$user['id']." && idAlleanza = ".(int)$idAlly,true);
			if ($invit['id'] != '')
				$smarty->assign('info',utf8_encode("Il player ".$_POST['username']." � gi� stato invitato"));
			else
			{
				$smarty->assign('info',utf8_encode("Il player ".$_POST['username']." � stato invitato"));
				$db->query("INSERT INTO ".ALL_INVITI." SET idUser = ".(int)$user['id'].", idAlleanza = ".$idAlly.", data = ".time()." ");
			}
		}
	}


	$smarty->assign('invita',true);

	// Estraggo la lista dei player invitati
	$sql = "SELECT ".USERS.".*, ".ALL_INVITI.".data ";
	$sql .= " FROM ".USERS." JOIN ".ALL_INVITI." ON ".USERS.".id = ".ALL_INVITI.".idUser ";
	$sql .= " WHERE ".ALL_INVITI.".idAlleanza = ".(int)$idAlly;
	$sql .= " ORDER BY ".USERS.".username ";
	$player = $db->getData($sql);
	$smarty->assign('player',$player);

	$smarty->assign('invita',true);
}

if ($_GET['mode'] == 'annullaInvito')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['invita'] == 1) || ($ruolo['fondatore'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=invita");

	$db->query("DELETE FROM ".ALL_INVITI." WHERE idAlleanza = ".(int)$idAlly." && idUser = ".(int)$_GET['id']." ");
	redirect("alleanze.php?mode=invita");
}
if ($_GET['mode'] == 'gestisciRuoli')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['poteri'] == 1))
		$permessi = true;
	
	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	// Va bene, ho i permessi
	if (isset($_POST['modifica']))
	{
		// Modifico i vari ruoli
		foreach ((array)$_POST['ruolo'] as $id => $ruolo)
		{
			if ($ruolo['elimina'] != '')
			{
				// Verifico se posso eliminarlo intanto..
				$info = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE id = ".(int)$id." ",true);
				if (($info['fondatore'] == 0) && ($info['iniziale'] == 0))
				{
					// Prima modifico il ruolo di chi aveva questo ruolo

					// Cerco quindi il ruolo iniziale
					$iniz = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE iniziale = 1 && idAlleanza = ".(int)$idAlly,true);
					// Aggiorno..
					$db->query("UPDATE ".USERS." SET idRuolo = ".(int)$iniz['id']." WHERE idRuolo = ".(int)$id." && idAlleanza = ".(int)$idAlly." ");
					// Finalmente elimino
					$db->query("DELETE FROM ".ALL_RUOLI." WHERE id = ".(int)$id." && idAlleanza = ".(int)$idAlly." ");
				}
			}
			else
			{
				$sql = " UPDATE ".ALL_RUOLI." SET ";
				$sql .= " espelli = '".(int)$ruolo['espelli']."' ";
				$sql .= " , circolari = '".(int)$ruolo['circolari']."' ";
				$sql .= " , diplomazia = '".(int)$ruolo['diplomazia']."' ";
				$sql .= " , invita = '".(int)$ruolo['invita']."' ";
				$sql .= " , gibli = '".(int)$ruolo['gibli']."' ";
				$sql .= " , poteri = '".(int)$ruolo['poteri']."' ";
				$sql .= " , villaggi = '".(int)$ruolo['villaggi']."' ";
				$sql .= " , ricerche = '".(int)$ruolo['ricerche']."' ";
				$sql .= " , ruolo = '".$ruolo['ruolo']."' ";
				$sql .= " , descrizione = '".(int)$ruolo['descrizione']."' ";
				$sql .= " , pallini = '".(int)$ruolo['pallini']."' ";
				$sql .= " WHERE id = ".$id." && idAlleanza = ".(int)$idAlly." ";
			}
			$db->query($sql);
		}
		if ($_POST['newRuolo']['ruolo'] != '')
		{
			$ruolo = $_POST['newRuolo'];
			$sql = " INSERT INTO ".ALL_RUOLI." SET ";
			$sql .= " espelli = '".(int)$ruolo['espelli']."' ";
			$sql .= " , circolari = '".(int)$ruolo['circolari']."' ";
			$sql .= " , diplomazia = '".(int)$ruolo['diplomazia']."' ";
			$sql .= " , invita = '".(int)$ruolo['invita']."' ";
			$sql .= " , gibli = '".(int)$ruolo['gibli']."' ";
			$sql .= " , poteri = '".(int)$ruolo['poteri']."' ";
			$sql .= " , villaggi = '".(int)$ruolo['villaggi']."' ";
			$sql .= " , ricerche = '".(int)$ruolo['ricerche']."' ";
			$sql .= " , ruolo = '".$ruolo['ruolo']."' ";
			$sql .= " , descrizione = '".(int)$ruolo['descrizione']."' ";
			$sql .= " , pallini = '".(int)$ruolo['pallini']."' ";
			$sql .= " , idAlleanza = ".(int)$idAlly." ";
			$db->query($sql);
		}
	}
	if (isset($_POST['cedi']))
	{
		// Il player deve esistere e deve essere presente in alleanza
		$player = $db->query("SELECT * FROM ".USERS." WHERE username LIKE '%".$_POST['username']."%' LIMIT 0,1",true);
		if ($player['id'] != '')
		{
			if ($player['idAlleanza'] == $loginManager->user['idAlleanza'])
			{
				// Verifico quale � il mio ruolo ( devo essere fondatore ovviamente.. )
				if ($ruolo['fondatore'] == 1)
				{
					if ($player['id'] != $loginManager->user['id'])
					{
						// Beh se il player esiste, � nella mia ally.. io sono il fondatore, direi che � tutto ok
						// Ottengo quale � il ruolo del fondatore e quale � il ruolo di default
						$fond = $db->query("SELECT id FROM ".ALL_RUOLI." WHERE fondatore = 1 && idAlleanza = ".(int)$loginManager->user['idAlleanza'],true);
						$base = $db->query("SELECT id FROM ".ALL_RUOLI." WHERE iniziale = 1 && idAlleanza = ".(int)$loginManager->user['idAlleanza'],true);
						
						// Aggiorno i 2 player
						$db->query("UPDATE ".USERS." SET idRuolo = ".(int)$fond['id']." WHERE id = ".(int)$player['id']);
						$db->query("UPDATE ".USERS." SET idRuolo = ".(int)$base['id']." WHERE id = ".(int)$loginManager->user['id']);
						$_SESSION['info'] = 'Hai ceduto il ruolo di fondatore a '.$player['username'];
						redirect('/alleanze.php?mode=detail&id='.$loginManager->user['idAlleanza']);
					}
					else
						$info = utf8_encode('Sei gi� il fondatore!');
				}
				else
					$info = 'Per cedere il ruolo devi essere tu il fondatore!';
			}
			else
				$info = utf8_encode('Il player <b>'.$_POST['username'].'</b> non � nella tua alleanza');
		}
		else
			$info = 'Il player <b>'.$_POST['username'].'</b> non esiste';
	}
	
	if ($info != '') $smarty->assign('info',$info);
	$smarty->assign('fondatore',($ruolo['fondatore'] == 1));


	// Estraggo tutti i ruoli
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE idAlleanza = ".(int)$idAlly." ORDER BY fondatore DESC,iniziale DESC,ruolo ";
	$ruoli = $db->getData($sql);
	$smarty->assign('ruoli',$ruoli);

	$smarty->assign('gestisciRuoli',true);
}
if ($_GET['mode'] == 'espelli')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['espelli'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	// Verifico se il player � in quell'alleanza
	$play = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['id'],true);
	if ($play['idAlleanza'] == $idAlly)
	{
		$sql = "UPDATE ".USERS." SET idAlleanza = 0, idRuolo = 0 WHERE id = ".$_GET['id']." && idAlleanza = ".(int)$idAlly;
		$db->query($sql);
		updateAllyNum($idAlly);
		lasciaAlly($_GET['id'],$idAlly);		
	}
	redirect("alleanze.php?mode=detail&id=".$idAlly);
}
if ($_GET['mode'] == 'cambiaNome')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if ($ruolo['fondatore'] == 1)
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	if (isset($_POST['nome']))
	{
		if (!preg_match('/^[a-z\d_]{3,10}$/i', $_POST['nome']))
			$info = utf8_encode('Il nome non pu� contenere spazi o caratteri speciali, solo lettere non accentate, numeri o "_"<br> deve essere lungo almeno 3 caratteri, massimo 10');

		if ($info == '')
		{
			// Verifico che nn esistano gi� altre alleanze con questo nome
			$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE nome LIKE '".$_POST['nome']."' && id != ".(int)$idAlly,true);
			if ($all['id'] != '')
				$info = 'Esiste gi&agrave; un alleanza con questo nome';
		}

		if ($info == '')
		{
			$db->query("UPDATE ".ALLEANZE." SET nome = '".addslashes($_POST['nome'])."' WHERE id = ".(int)$idAlly);
			redirect("alleanze.php?mode=detail&id=".$idAlly);
		}
		else
			$smarty->assign('info',$info);

	}
	$alleanza = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);
	$smarty->assign('alleanza',$alleanza);
	$smarty->assign('cambiaNome',true);

}
if ($_GET['mode'] == 'cambiaRuolo')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['poteri'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	if (isset($_POST['Cambia']))
	{
		// Verifico x ulteriore sicurezza che il ruolo non sia "fondatore"
		$ruolo = $db->query("SELECT * FROM ".ALL_RUOLI." WHERE idAlleanza = ".(int)$idAlly." && fondatore = 0 && id = ".(int)$_POST['idRuolo'],true);
		if ($ruolo['id'] != '')
		{
			$sql = " UPDATE ".USERS." SET idRuolo = ".(int)$_POST['idRuolo']." WHERE id = ".(int)$_POST['idUser']." && idAlleanza = ".(int)$idAlly." ";
			$db->query($sql);
			redirect("alleanze.php?mode=detail&id=".$idAlly);
		}
		else
			redirect("alleanze.php?mode=detail&id=".$idAlly);

	}
	// Mostro la lista dei possibili ruoli
	$ruoli = $db->getData("SELECT * FROM ".ALL_RUOLI." WHERE idAlleanza = ".$idAlly." && fondatore = 0");
	$selRuoli = array();
	foreach ($ruoli as $ruolo)
		$selRuoli[$ruolo['id']] = $ruolo['ruolo'];
	$smarty->assign('ruoli',$selRuoli);

	// Ottengo informazioni sull'utente
	$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['id'],true);
	$smarty->assign('utente',$user);

	$smarty->assign('cambiaRuolo',true);
}
if ($_GET['mode'] == 'diplomazia')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['diplomazia'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	// Verifico se devo creare 1 nuovo patto
	if (isset($_POST['alleanza']))
	{
		$error = '';
		// Cerco l'id id questa alleanza
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE nome LIKE '".$_POST['alleanza']."' ",true);
		if ($_POST['alleanza'] == '')
			$error = 'Inserisci il nome dell\'alleanza';
		if (($error == '') && ($all['id'] == ''))
			$error = 'L\'alleanza "'.$_POST['alleanza'].'" non esiste';
		if (($error == '') && ($all['id'] == $idAlly))
			$error = 'Non puoi fare patti con la tua stessa alleanza';
		if ($error == '')
		{
			// Vedo se ho patti con questa alleanza
			$patto = $db->query("SELECT * FROM ".ALL_DIPLOMAZIA." WHERE ((idAlleanza1 = ".(int)$all['id']." || idAlleanza2 = ".(int)$all['id'].") && (idAlleanza1 = ".(int)$idAlly." || idAlleanza2 = ".(int)$idAlly."))",true);
			if ($patto['id'] != '')
				$error = utf8_encode('Hai gi� un patto con questa alleanza / una richiesta in attesa, eliminala prima di proseguire');
		}
		if ($error == '')
		{
			if ($_POST['tipo'] == 'alleanza')
				$_POST['tipo'] = 'rich_ally';
			elseif ($_POST['tipo'] == 'guerra')
				$_POST['tipo'] = 'guerra';
			elseif ($_POST['tipo'] == 'pnb')
				$_POST['tipo'] = 'rich_pnb';
			else
				$error = 'Seleziona un tipo di patto';
		}

		if ($error != '')
			$smarty->assign('info',$error);
		else
		{
			// Creo un nuovo patto
			$sql = "INSERT INTO ".ALL_DIPLOMAZIA." SET tipo = '".$_POST['tipo']."',idAlleanza2 = ".(int)$all['id']." , idAlleanza1 = ".(int)$idAlly;
			$db->query($sql);
			$smarty->assign('info','Operazione eseguita');
		}
	}
	if ($_GET['action'] == 'recidi')
	{
		// Elimino il patto
		$db->query("DELETE FROM ".ALL_DIPLOMAZIA." WHERE ((idAlleanza1 = ".$idAlly.") || (idAlleanza2 = ".$idAlly.")) && id = ".(int)$_GET['id']." ");
		redirect("alleanze.php?mode=diplomazia");
	}
	if ($_GET['action'] == 'accetta')
	{
		// Estraggo il patto
		$patto = $db->query("SELECT * FROM ".ALL_DIPLOMAZIA." WHERE idAlleanza2 = ".$idAlly." && id = ".(int)$_GET['id'],true);
		if ($patto['id'] == '')
			redirect("alleanze.php?mode=diplomazia");
		else
		{
			// Vedo che tipo di patto �
			if ($patto['tipo'] == 'rich_pnb')
				$patto['tipo'] = 'pnb';
			elseif ($patto['tipo'] = 'rich_ally')
				$patto['tipo'] = 'alleanza';
			$db->query("UPDATE ".ALL_DIPLOMAZIA." SET tipo = '".$patto['tipo']."' WHERE id = ".(int)$patto['id']);
			redirect("alleanze.php?mode=diplomazia");
		}
	}
	// Ottengo le alleanze alleate/ostili
	$sql = "SELECT * FROM ".ALL_DIPLOMAZIA." WHERE idAlleanza1 = ".(int)$idAlly." || idAlleanza2 = ".(int)$idAlly;
	$patti = $db->getData($sql);
	$pattiOk = array();
	$richieste = array();

	foreach ($patti as $patto)
	{
		// Estraggo le info sull'altra alleanza
		$idAll = '';
		if ($patto['idAlleanza1'] == $idAlly)
			$idAll = $patto['idAlleanza2'];
		else
			$idAll = $patto['idAlleanza1'];
		$all = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAll,true);
		$patto['alleanza'] = $all['nome'];
		if ($patto['idAlleanza2'] == $idAlly)
			$patto['accetta'] = true;
		else
			$patto['accetta'] = false;
		$patto['elimina'] = true;

		if ($patto['tipo'] == 'rich_ally')
		{
			$patto['tipo'] = 'Richiesta di Alleanza';
			$richieste[] = $patto;
		}
		elseif ($patto['tipo'] == 'rich_pnb')
		{
			$patto['tipo'] = 'Richiesta di PNB';
			$richieste[] = $patto;
		}
		elseif ($patto['tipo'] == 'guerra')
		{
			$patto['tipo'] = 'Guerra';
			if ($patto['idAlleanza1'] != $idAlly)
				$patto['elimina'] = false;

			$pattiOk[] = $patto;
		}
		elseif ($patto['tipo'] == 'alleanza')
		{
			$patto['tipo'] = 'Alleanza';
			$pattiOk[] = $patto;
		}
		elseif ($patto['tipo'] == 'pnb')
		{
			$patto['tipo'] = 'Patto di non belligeranza';
			$pattiOk[] = $patto;
		}
	}

	$smarty->assign('pattiOk',$pattiOk);
	$smarty->assign('richieste',$richieste);

	$smarty->assign('gestisciDiplomazia',true);
}

if ($_GET['mode'] == 'descrizione')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['descrizione'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

	if (isset($_POST['Salva']))
	{
		// Se devo salvare..
		$sql = " UPDATE ".ALLEANZE." SET descrizione = \"".$_POST['descrizione']."\" WHERE id = ".(int)$idAlly."";
		$db->query($sql);
		redirect("alleanze.php?mode=detail&id=".$idAlly);
	}

	$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);
	$smarty->assign('desc',$ally['descrizione']);
	$smarty->assign('descrizione',true);
}

if (($_GET['mode'] == 'ambasciata') || ($_GET['mode'] == ''))
{
	// Se ho gi� 1 alleanza, mi porto a quella pagina
	if ($loginManager->user['idAlleanza'] != 0)
	{
		redirect("alleanze.php?mode=detail&id=".$loginManager->user['idAlleanza']);
		exit;
	}

	// Non ho 1 alleanza
	// Vedo per� se ho inviti
	$sql = "SELECT ".ALLEANZE.".* , ".ALL_INVITI.".data ";
	$sql .= " FROM ".ALLEANZE." JOIN ".ALL_INVITI." ON ".ALLEANZE.".id = ".ALL_INVITI.".idAlleanza ";
	$sql .= " WHERE ".ALL_INVITI.".idUser = ".(int)$loginManager->user['id'];
	$inviti = $db->getData($sql);
	$smarty->assign('inviti',$inviti);

	$smarty->assign('ambasciata',true);
}
if ($_GET['mode'] == 'reportAlly')
{
	$idAlly = (int)$loginManager->user['idAlleanza'];
	$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$idAlly,true);

	// Verifico che permessi ho
	if ($ally['id'] <= 0)
		redirect("alleanze.php");

	if ($_POST['filtra'] != '')
	{
		$opt = json_decode($loginManager->user['options'],true);
		$opt['all_filter'] = $_POST['filtro'];
		$loginManager->user['options'] = json_encode($opt);
		$db->query("UPDATE ".USERS." SET options = '".addslashes($loginManager->user['options'])."' WHERE id = ".(int)$loginManager->user['id']);
		$loginManager->updateLogin();
	}

	$opt = json_decode($loginManager->user['options'],true);
	$filter = $opt['all_filter'];
	if ($filter == '')
	{
		$filter['raid_att'] = $filter['spy_att'] = $filter['att_att'] = $filter['dis_att'] = $filter['ass_att'] = 1;
		$filter['raid_dif'] = $filter['spy_dif'] = $filter['att_dif'] = $filter['dis_dif'] = $filter['ass_dif'] = 1;
	}
	$smarty->assign('filtro',$filter);
	
	$cond = array();
	if ($filter['raid_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_RAZ."' && att.idAlleanza = ".$idAlly.") ";
	if ($filter['att_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ATT."' && att.idAlleanza = ".$idAlly.") ";
	if ($filter['dis_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_DIS."' && att.idAlleanza = ".$idAlly.") ";
	if ($filter['ass_att'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ASS."' && att.idAlleanza = ".$idAlly.") ";
	if ($filter['raid_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_RAZ."' && (dif.idAlleanza = ".$idAlly." || villDif.idAlleanza = ".$idAlly.")) ";
	if ($filter['att_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ATT."' && (dif.idAlleanza = ".$idAlly." || villDif.idAlleanza = ".$idAlly.")) ";
	if ($filter['dis_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_DIS."' && (dif.idAlleanza = ".$idAlly." || villDif.idAlleanza = ".$idAlly.")) ";
	if ($filter['ass_dif'] != '') $cond[] = "(".REPORT.".tipo = '".MESS_REP_ASS."' && (dif.idAlleanza = ".$idAlly." || villDif.idAlleanza = ".$idAlly.")) ";
	
	$sql = "SELECT ".REPORT.".* , att.username as attaccante, dif.username as difensore";
	$sql .= " , villDif.x as dif_x, villDif.y as dif_y, villDif.nome as dif_vill ";
	$sql .= " , villAtt.x as att_x, villAtt.y as att_y, villAtt.nome as att_vill ";
	$sql .= " , villAtt.idAlleanza as att_idAll , villDif.idAlleanza as dif_idAll ";
	$sql .= " , att.idAlleanza as att_ally ";
	$sql .= " FROM ".REPORT." ";
	$sql .= " LEFT JOIN ".USERS." as att ON att.id = ".REPORT.".idAttaccante ";
	$sql .= " LEFT JOIN ".USERS." as dif ON dif.id = ".REPORT.".idDifensore ";
	$sql .= " LEFT JOIN ".VILLAGE." as villDif ON ".REPORT.".idVillDif = villDif.id ";
	$sql .= " LEFT JOIN ".VILLAGE." as villAtt ON ".REPORT.".idVillAtt = villAtt.id ";
	$sql .= " WHERE (att.idAlleanza = ".$idAlly." || dif.idAlleanza = ".$idAlly." || villDif.idAlleanza = ".$idAlly.") ";
	if (sizeof($cond) > 0) $sql .= " && (".implode(" || ",$cond)." ) ";
	$sql .= " ORDER BY time DESC LIMIT 0,100 ";
	$reports = $db->getData($sql);
	foreach ($reports as $id => $rep)
	{
		if ($rep['tipo'] == MESS_REP_RAZ)
			$reports[$id]['tipo'] = 'Razzia';
		elseif ($rep['tipo'] == MESS_REP_SPY)
			$reports[$id]['tipo'] = 'Spionaggio';
		elseif ($rep['tipo'] == MESS_REP_ATT)
			$reports[$id]['tipo'] = 'Attacco';
		elseif ($rep['tipo'] == MESS_REP_DIS)
			$reports[$id]['tipo'] = 'Distruzione';
		elseif ($rep['tipo'] == MESS_REP_ASS)
			$reports[$id]['tipo'] = 'Assedio';
		else
			$reports[$id]['tipo'] = 'Sconosciuto';
		
		if ($rep['att_idAll'] > 0)
		{
			$all = $db->query("SELECT nome FROM ".ALLEANZE." WHERE id = ".(int)$rep['att_idAll'],true);
			$report[$id]['attaccante'] = $all['nome'];
		}
		if ($rep['dif_idAll'] > 0)
		{
			$all = $db->query("SELECT nome FROM ".ALLEANZE." WHERE id = ".(int)$rep['dif_idAll'],true);
			$reports[$id]['difensore'] = $all['nome'];
		}

		if ($rep['att_ally'] == $loginManager->user['idAlleanza'])
			$reports[$id]['att'] = true;
		else
			$reports[$id]['att'] = false;
		
		$reports[$id]['bottino'] = ($rep['legno']+$rep['ferro']+$rep['argilla']+$rep['pietra'])/1000;
		if ($rep['capacity'] > 0)
			$reports[$id]['perc'] = round((($rep['legno']+$rep['ferro']+$rep['argilla']+$rep['pietra'])/$rep['capacity'])*100);
		else
			$reports[$id]['perc'] = 0;
	}
	$smarty->assign('reports',$reports);
	$smarty->assign('report',true);
}

if ($_GET['mode'] == 'fonda')
{
	$idAlly = $loginManager->user['idAlleanza'];

	// Verifico che permessi ho
	$sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
	$permessi = false;
	$ruolo = $db->query($sql,true);
	if (($ruolo['fondatore'] == 1) || ($ruolo['villaggi'] == 1))
		$permessi = true;

	if (!$permessi)
		redirect("alleanze.php?mode=detail&id=".$idAlly);

  if (isset($_POST['Rinomina']))
  {
    foreach ($_POST['vill'] as $id => $nome)
      $db->query('UPDATE '.VILLAGE.' SET nome = "'.$nome.'" WHERE id = '.(int)$id.' && idAlleanza = '.(int)$loginManager->user['idAlleanza']);
  }
  
  // Estraggo i villaggi dell'alleanza per permettergli di rinominarli
  $vills = $db->getData('SELECT * FROM '.VILLAGE.' WHERE idAlleanza = '.(int)$loginManager->user['idAlleanza']);
  $numVill = sizeof($vills);
  if ($numVill > 0)
  {
    $smarty->assign('aVillaggi',$vills);
    $smarty->assign('rinomina',true);
  }
  
	// Verifico quanti villaggi ha questa alleanza, al massimo sono 10
	if ($numVill< 10)
	{
		// Verifico se hanno abbastanza ricerche
		// Ottengo la ricerca
		$ric = $all_researchManager->getResearch($loginManager->user['idAlleanza']);
		if (($ric[4]['livello'] < ($numVill+1)) || ($ric[4]['livello'] == ''))
		 $info = 'Non hai ancora raggiunto il livello '.($numVill+1).' della ricerca "'.$ric[4]['nome'].'", necessaria per poter fondare un villaggio';

		// Verifico se hanno abbastanza ghibli per farlo
		if ($info == '')
		{
			$ally = $db->query("SELECT * FROM ".ALLEANZE." WHERE id = ".(int)$loginManager->user['idAlleanza'],true);
			if ($ally['gibli'] < 10000)
				$info = 'La tua alleanza non possiede abbastanza gibli per poter fondare un villaggio';
		}


		if (isset($_POST['Fonda']))
		{
			$minDist = 10;
			// Verifico che non ne esista gi� uno a queste coordinate
			$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE x = ".(int)$_POST['x']." && y = ".$_POST['y'],true);
			if ($vill['id'] != '')
				$info = 'A queste coordinate esiste già un villaggio';

			// Se non esiste, devo verificare la distanza dal villaggio pi� vicino, devono essere almeno 10 caselle linea d'aria
			// Visto che non mi va di creare un indice geo sulle coordinate solo per fare 1 stupida distanza di 10 caselle, prendo ed estraggo tutto quello che c'�
			// tra -5x e +5x, -5y e +5y, dopo di che verifico l'effettiva distanza, geniale no?
			if ($info == '')
			{
				$sX = $_POST['x']-$minDist;
				$eX = $_POST['x']+$minDist;
				$sY = $_POST['y']-$minDist;
				$eY = $_POST['y']+$minDist;
				$vills = $db->getData("SELECT * FROM	".VILLAGE." WHERE x > ".(int)$sX." && x < ".(int)$eX." && y > ".$sY." && y < ".$eY." && idAlleanza > 0");
				foreach ((array)$vills as $vill)
				{
					// Calcolo la distanza reale dal punto dove dovrei posizionare il villaggio
					$x = $_POST['x']-$vill['x'];
					$y = $_POST['y']-$vill['y'];
					$dist = pow((pow($x,2)+pow($y,2)),0.5);
					// Verifico la distanza
					if ($dist <= $minDist)
						$info = "L'avamposto è troppo vicino agli altri Avamposti, devono esserci almeno ".$minDist." caselle di distanza tra di loro. ";;
				}
			}

			if ($info == '')
			{
				// Creo un nuovo villaggio
				$sql = "INSERT INTO ".VILLAGE." SET ";
				$sql .= " x = ".(int)$_POST['x'];
				$sql .= " , y = ".(int)$_POST['y'];
				$sql .= " , idAlleanza = ".(int)$loginManager->user['idAlleanza'];
				$sql .= " , nome = 'Avamposto di Ricerca' ";
				$db->query($sql);

				// Scalo i dindi dall'alleanza
				$db->query("UPDATE ".ALLEANZE." SET gibli = gibli - 10000 WHERE id = ".(int)$loginManager->user['idAlleanza']);

				// Redirigo alla gestione villaggi
				redirect("alleanze.php?mode=gestisciVillaggi&id=".$idAlly);
				exit;
			}
		}

		// Gli domando le coordinate
		$smarty->assign('fonda',true);

		if ($info != '')
			$smarty->assign('info',$info);
	}
	else
	{
		$smarty->assign('info','La tua alleanza possiede già 10 villaggi, non puoi fondarne altri');
	}


  
}

if ($_GET['mode'] == 'gestioneForum')
{
  $idAlly = $loginManager->user['idAlleanza'];

  // Verifico che permessi ho
  $sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
  $permessi = false;
  $ruolo = $db->query($sql,true);
  if (($ruolo['fondatore'] == 1) || ($ruolo['forum'] == 1))
    $permessi = true;

  if (!$permessi)
    redirect("alleanze.php?mode=detail&id=".$idAlly);
  
  $smarty->assign('gestioneForum',true);
  
  if (isset($_POST['Crea']))
  {
    $spam = 0;
    if ($_POST['tipo'] == 'spam') $spam = 1;
    
    $last = $db->query('SELECT ordine FROM '.FORUM_NAME.' WHERE idAlleanza = '.$idAlly.' ORDER BY ordine DESC',true);
    
    $sql = 'INSERT INTO '.FORUM_NAME.' SET ';
    $sql .= ' nome = "'.$_POST['nome'].'"';
    $sql .= ' , ordine = '.((int)$last['ordine']+1).' ';
    $sql .= ' , idAlleanza = '.$idAlly.' ';
    $sql .= ' , spam = '.$spam.' ';
    $db->query($sql);
  }
  if (isset($_POST['Ordina']))
  {
    foreach ($_POST['ordine'] as $id => $or)
      $db->query('UPDATE '.FORUM_NAME.' SET ordine = '.(int)$or.' WHERE id = '.(int)$id.' && idAlleanza = '.(int)$idAlly);
  }
  // Estraggo tutti i forum di questa alleanza
  $forum = $db->getData('SELECT * FROM '.FORUM_NAME.' WHERE idAlleanza = '.$idAlly.' ORDER BY ordine');
  $smarty->assign('forum',$forum);
}
if ($_GET['mode'] == 'editForum')
{
  $idAlly = $loginManager->user['idAlleanza'];

  // Verifico che permessi ho
  $sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
  $permessi = false;
  $ruolo = $db->query($sql,true);
  if (($ruolo['fondatore'] == 1) || ($ruolo['forum'] == 1))
    $permessi = true;

  if (!$permessi)
    redirect("alleanze.php?mode=detail&id=".$idAlly); 
    
  $forum = $db->query('SELECT * FROM '.FORUM_NAME.' WHERE idAlleanza = '.$idAlly.' && id = '.$_GET['id'],true);
  if (!isSetID($forum['id']))
    redirect("alleanze.php?mode=detail&id=".$idAlly); 
  
  $gruppi = $db->getData('SELECT * FROM '.ALL_RUOLI.' WHERE idAlleanza = '.$idAlly);
  
  if (isset($_POST['Modifica']))
  {
    $spam = 0;
    if ($_POST['tipo'] == 'spam') $spam = 1;
    
    $perm = array();
    $perm['read'] = array();
    $perm['write'] = array();
    $perm['edit'] = array();
    foreach ((array)$gruppi as $gr)
    {
      if ($_POST['perm']['read'][$gr['id']])
        $perm['read'][$gr['id']] = 1;
      if ($_POST['perm']['write'][$gr['id']])
        $perm['write'][$gr['id']] = 1;
      if ($_POST['perm']['edit'][$gr['id']])
        $perm['edit'][$gr['id']] = 1;
    }
    // Se ho lasciato tutti i check su 'read', allora non setto niente
    // questo perchè significa che 'tutti' possono leggere, se mi segnassi gli id dei gruppi e dovessero creare un nuovo gruppo
    // allora quel nuovo gruppo non avrebbe i permessi, se invece qualche permesso lo levano, i nuovi gruppi devono essere per forza abilitati
    if (sizeof($perm['read']) == sizeof($gruppi))
      $perm['read'] = array();
    if (sizeof($perm['write']) == sizeof($gruppi))
      $perm['write'] = array();
    
    $perm = json_encode($perm);
    $sql = 'UPDATE '.FORUM_NAME.' SET nome = "'.$_POST['nome'].'"';
    $sql .= ' , spam = '.$spam.' ';
    $sql .= ' , permessi = "'.addslashes($perm).'"';
    $sql .= ' WHERE id = '.(int)$forum['id'];
    $db->query($sql);

    $forum = $db->query('SELECT * FROM '.FORUM_NAME.' WHERE idAlleanza = '.$idAlly.' && id = '.$_GET['id'],true);
      
  }

  $perm = json_decode($forum['permessi'],true);
  if (($perm['read'] == '') || (sizeof($perm['read']) == 0))
  {
    $perm['read'] = array();
    foreach ($gruppi as $gr)
      $perm['read'][$gr['id']] = 1;
  } 
  if (($perm['write'] == '') || (sizeof($perm['write']) == 0))
    $perm['write'] = $perm['read'];

  if ($perm['edit'] == '') $perm['edit'] = array();
  
  // Cerco i gruppi di questa alleanza
  $gruppi = $db->getData('SELECT * FROM '.ALL_RUOLI.' WHERE idAlleanza = '.$idAlly);
  
  foreach ($gruppi as $id => $gr)
  {
    $gr['read']['name'] = 'perm[read]['.$gr['id'].']';
    $gr['read']['val'] = $perm['read'][$gr['id']];
    
    $gr['write']['name'] = 'perm[write]['.$gr['id'].']';
    $gr['write']['val'] = $perm['write'][$gr['id']];;
    
    $gr['edit']['name'] = 'perm[edit]['.$gr['id'].']';
    $gr['edit']['val'] = $perm['edit'][$gr['id']];;
    $gruppi[$id] = $gr;
  }

  $smarty->assign('editForum',true);
  $smarty->assign('gruppi',$gruppi);
  $smarty->assign('forum',$forum);
}
if ($_GET['mode'] == 'deleteForum')
{
  $idAlly = $loginManager->user['idAlleanza'];

  // Verifico che permessi ho
  $sql = "SELECT * FROM ".ALL_RUOLI." WHERE id = ".$loginManager->user['idRuolo'];
  $permessi = false;
  $ruolo = $db->query($sql,true);
  if (($ruolo['fondatore'] == 1) || ($ruolo['forum'] == 1))
    $permessi = true;

  if (!$permessi)
    redirect("alleanze.php?mode=detail&id=".$idAlly); 
    
  $forum = $db->query('SELECT * FROM '.FORUM_NAME.' WHERE idAlleanza = '.$idAlly.' && id = '.$_GET['id'],true);
  if (!isSetID($forum['id']))
    redirect("alleanze.php?mode=detail&id=".$idAlly); 
  
   // Ottengo tutti i topic legati a questo fourm
  $topic = $db->getData('SELECT id FROM '.FORUM_TOPIC.' WHERE idForum = '.$_GET['id']);
  foreach ((array)$topic as $top)
  {
    // Elimino tutti i messaggi del topic
    $db->query('DELETE FROM '.FORUM_MESS.' WHERE idTopic = '.(int)$top['id']);
    // Elimino le notifiche relative al topic
    $db->query('DELETE FROM '.NOTIFY.' WHERE idType = '.MESS_TYPE_FORUM.' && idLink = '.(int)$top['id']);
  }
  // Elimino tutti i topic del forum
  $db->query('DELETE FROM '.FORUM_TOPIC.' WHERE idForum = '.$_GET['id']);
  // Elimino il forum
  $db->query('DELETE FROM '.FORUM_NAME.' WHERE id = '.$_GET['id']);
  
  redirect('alleanze.php?mode=gestioneForum');
}
// Aggiungo le info x il footer
footer();
$smarty->display("alleanze.tpl");
?>
