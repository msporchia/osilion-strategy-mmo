<?php				
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

if (!$masterLogin->isLogged())
  redirect("/");
if (!$masterLogin->user['admin'] > 0)
	redirect("/");

$ser = $db->query("SELECT * FROM ".SERVER." WHERE num = '".$_GET['num']."' ",true);
if ($ser['id'] == '')
	redirect('/');

head();
$smarty->assign('ser',$ser);

// ATTENZIONE: Annullo il link al db master..
$db = new Db(DB_HOST,DB_USER,DB_PASS,BASE_DB.$ser['num'], false);

$ricerche[10]['id'] = 10;
$ricerche[10]['nome'] = 'Magia Arcana';
$ricerche[3]['id'] = 3;
$ricerche[3]['nome'] = 'Ingegneria';
$ricerche[5]['id'] = 5;
$ricerche[5]['nome'] = 'Guaritori';
$ricerche[16]['id'] = 16;
$ricerche[16]['nome'] = 'Empatia';
$ricerche[17]['id'] = 17;
$ricerche[17]['nome'] = 'Falconeria';
$ricerche[4]['id'] = 4;
$ricerche[4]['nome'] = 'Arti Mediche';
$ricerche[8]['id'] = 8;
$ricerche[8]['nome'] = 'Esperto di Trappole';
$ricerche[9]['id'] = 9;
$ricerche[9]['nome'] = 'Guida';
$ricerche[6]['id'] = 6;
$ricerche[6]['nome'] = 'Avvistamento';
$ricerche[7]['id'] = 7;
$ricerche[7]['nome'] = 'Evasione';
$ricerche[2]['id'] = 2;
$ricerche[2]['nome'] = 'Accademia Militare';
$ricerche[15]['id'] = 15;
$ricerche[15]['nome'] = 'Commercio';
$ricerche[11]['id'] = 11;
$ricerche[11]['nome'] = 'Piccozza';
$ricerche[12]['id'] = 12;
$ricerche[12]['nome'] = 'Scalpello';
$ricerche[13]['id'] = 13;
$ricerche[13]['nome'] = 'Setaccio';
$ricerche[14]['id'] = 14;
$ricerche[14]['nome'] = 'Ascia';
$ricerche[51]['id'] = 51;
$ricerche[51]['nome'] = 'Potenzia Miliziano';
$ricerche[52]['id'] = 52;
$ricerche[52]['nome'] = 'Potenzia Guardia Armata';
$ricerche[53]['id'] = 53;
$ricerche[53]['nome'] = 'Potenzia Spadaccino';
$ricerche[54]['id'] = 54;
$ricerche[54]['nome'] = 'Potenzia Fromboliere';
$ricerche[55]['id'] = 55;
$ricerche[55]['nome'] = 'Potenzia Arciere';
$ricerche[56]['id'] = 56;
$ricerche[56]['nome'] = 'Potenzia Balestriere';
$ricerche[57]['id'] = 57;
$ricerche[57]['nome'] = 'Potenzia Picchiere';
$ricerche[58]['id'] = 58;
$ricerche[58]['nome'] = 'Potenzia Paladino';
$ricerche[59]['id'] = 59;
$ricerche[59]['nome'] = 'Potenzia Carro da Guerra';
$ricerche[60]['id'] = 60;
$ricerche[60]['nome'] = 'Potenzia Biga';
$ricerche[61]['id'] = 61;
$ricerche[61]['nome'] = 'Potenzia Cavaliere';
$ricerche[62]['id'] = 62;
$ricerche[62]['nome'] = 'Potenzia Arciere a Cavallo';
$ricerche[63]['id'] = 63;
$ricerche[63]['nome'] = 'Potenzia Lanciere a Cavallo';
$ricerche[64]['id'] = 64;
$ricerche[64]['nome'] = 'Potenzia Signore della Guerra';
$ricerche[65]['id'] = 65;
$ricerche[65]['nome'] = 'Potenzia Catapulta';

// Verifico se mi ha passato qualche villaggio
$user = $db->query("SELECT * FROM ".USERS." WHERE id = ".(int)$_GET['idUser'],true);
if ($user['id'] == '')
	redirect('/'.$ser['num'].'/admin.html');

if (isset($_POST['Aggiorna']))
{
	// Passo tutte le strutture
	foreach ($_POST['ric'] as $idRic => $ric)
	{
		// Verifico se devo eliminarla
		if (($ric['livello'] <= 0) || ($ric['livello'] == ''))
		{
			// Elimino, se nn esiste.. nn succede nulla
			$db->query("DELETE FROM ".RICERCHE." WHERE idRicerca = ".(int)$idRic." && idUser = ".(int)$user['id']." ");
		}
		else
		{
			// Verifico se esiste già, in quel caso devo far un update al posto che un add
			$ri = $db->query("SELECT * FROM ".RICERCHE." WHERE idRicerca = ".(int)$idRic." && idUser = ".(int)$user['id'],true);
			if ($ri['id'] > 0)
				$db->query("UPDATE ".RICERCHE." SET livello = ".(int)$ric['livello'].", status = ".(int)$ric['status']." WHERE id = ".(int)$ri['id']);
			else
				$db->query("INSERT INTO ".RICERCHE." SET livello = ".(int)$ric['livello'].", status = ".(int)$ric['status'].",idUser = ".(int)$user['id'].", idRicerca = ".(int)$idRic);
		}
	}
}
	
$smarty->assign('ut',$user);

// Estraggo tutti gli edifici per questo villaggio
$ricerch = new Lista(RICERCHE);
$ricer = $ricerch->getData(''," WHERE idUser = ".(int)$_GET['idUser']);

$research = $ricerche;
foreach ((array)$ricer as $ric)
{
	$research[$ric['idRicerca']]['livello'] = $ric['livello'];
	$research[$ric['idRicerca']]['status'] = $ric['status'];
}
$smarty->assign('research',$research);

// Mostro la pagina di presentazione
$smarty->display("ricerche.tpl");
?>
