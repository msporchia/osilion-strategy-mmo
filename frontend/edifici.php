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

$strutture[3]['id'] = 3;
$strutture[3]['nome'] = 'Miniera di Argilla';
$strutture[30]['id'] = 30;
$strutture[30]['nome'] = 'Miniera di Argilla 2';
$strutture[31]['id'] = 31;
$strutture[31]['nome'] = 'Miniera di Argilla 3';
$strutture[2]['id'] = 2;
$strutture[2]['nome'] = 'Miniera di Pietra';
$strutture[20]['id'] = 20;
$strutture[20]['nome'] = 'Miniera di Pietra 2';
$strutture[21]['id'] = 21;
$strutture[21]['nome'] = 'Miniera di Pietra 3';
$strutture[1]['id'] = 1;
$strutture[1]['nome'] = 'Miniera di Ferro';
$strutture[18]['id'] = 18;
$strutture[18]['nome'] = 'Miniera di Ferro 2';
$strutture[19]['id'] = 19;
$strutture[19]['nome'] = 'Miniera di Ferro 3';
$strutture[4]['id'] = 4;
$strutture[4]['nome'] = 'Taglialegna';
$strutture[40]['id'] = 40;
$strutture[40]['nome'] = 'Taglialegna 2';
$strutture[41]['id'] = 41;
$strutture[41]['nome'] = 'Taglialegna 3';
$strutture[5]['id'] = 5;
$strutture[5]['nome'] = 'Fattoria';
$strutture[6]['id'] = 6;
$strutture[6]['nome'] = 'Fabbro';
$strutture[8]['id'] = 8;
$strutture[8]['nome'] = 'Torri di Guardia';
$strutture[9]['id'] = 9;
$strutture[9]['nome'] = 'Mura';
$strutture[10]['id'] = 10;
$strutture[10]['nome'] = 'Trappole';
$strutture[11]['id'] = 11;
$strutture[11]['nome'] = 'Castello';
$strutture[12]['id'] = 12;
$strutture[12]['nome'] = 'Caserma';
$strutture[14]['id'] = 14;
$strutture[14]['nome'] = 'Stalla';
$strutture[13]['id'] = 13;
$strutture[13]['nome'] = 'Officina';
$strutture[15]['id'] = 15;
$strutture[15]['nome'] = 'Magazzino';
$strutture[16]['id'] = 16;
$strutture[16]['nome'] = 'Lab. di Alchimia';
$strutture[17]['id'] = 17;
$strutture[17]['nome'] = 'Tempio';

// Verifico se mi ha passato qualche villaggio
$villaggi = new Lista(VILLAGE);
$vill = $db->query("SELECT * FROM ".VILLAGE." WHERE id = ".(int)$_GET['idVill'],true);
if ($vill['id'] == '')
	redirect('/'.$ser['num'].'/admin.html');
	
$smarty->assign('vill',$vill);

if (isset($_POST['Aggiorna']))
{
	// Passo tutte le strutture
	foreach ($_POST['stru'] as $idStru => $stru)
	{
		// Verifico se devo eliminarla
		if (($stru['livello'] <= 0) || ($stru['livello'] == ''))
		{
			// Elimino, se nn esiste.. nn succede nulla
			$db->query("DELETE FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStru." && idVillaggio = ".(int)$vill['id']." ");
		}
		else
		{
			// Verifico se esiste già, in quel caso devo far un update al posto che un add
			$st = $db->query("SELECT * FROM ".EDIFICI." WHERE idStruttura = ".(int)$idStru." && idVillaggio = ".(int)$vill['id'],true);
			if ($st['id'] > 0)
				$db->query("UPDATE ".EDIFICI." SET livello = ".(int)$stru['livello'].", status = ".(int)$stru['status']." WHERE id = ".(int)$st['id']);
			else
				$db->query("INSERT INTO ".EDIFICI." SET livello = ".(int)$stru['livello'].", status = ".(int)$stru['status'].",idVillaggio = ".(int)$vill['id'].", idStruttura = ".(int)$idStru);
		}
	}
}
// Estraggo tutti gli edifici per questo villaggio
$edifici = new Lista(EDIFICI);
$builds = $edifici->getData(''," WHERE idVillaggio = ".(int)$_GET['idVill']);

$stru = $strutture;
foreach ((array)$builds as $build)
{
	$stru[$build['idStruttura']]['livello'] = $build['livello'];
	$stru[$build['idStruttura']]['status'] = $build['status'];
}
$smarty->assign('stru',$stru);

// Mostro la pagina di presentazione
$smarty->display("edifici.tpl");
?>
