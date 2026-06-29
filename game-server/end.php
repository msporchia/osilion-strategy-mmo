<?php
define('END_PAGE',1);
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Estraggo l'alleanza vincente
$winAlly = $db->query("SELECT * FROM ".ALLEANZE." WHERE end_polvere > 0 ORDER BY end_polvere LIMIT 0,1",true);
$smarty->assign('winAlly',$winAlly);

function generateLink($numRecord = 0,$pagina = '',$post = '',$numPerPage = 10,$selezionata = 1)
{
	 $out = '';

	 // Conto quanti record sono
	 $num = $numRecord;

	 // Dato il numro di record li divido per il numero di record per pagina
	 $numPagine = ceil($num/$numPerPage);

	 // Se ho solo 1 pagina nn ha senso inserire il link per sfogliare le pagine
	 if ($numPagine <= 1)
			return $num.' record';

	 // Se ho più di un record allora inizio a mostrare le varie pagine
	 $out = 'Pagina ';

	 // Verifico se devo aggiungere qualche dato dopo il post
	 if ($post != '')
			$post = '&'.$post;

	 // Se ho più di 5 pagine devo mostrarne solo 1 parte
	 if ($numPagine > 6)
	 {
			// Ne mostro solo alcune

			$out = '<b>Pagine:</b> ';

			// Verifico se supero le prime 5 pagine
			if ($selezionata > 4)
				 $out .= '<a href="'.$pagina.'?pag=1'.$post.'">&lt</a>';

			// Determino da quando inizio a vedere le pagine
			$begin = $selezionata-3;
			// Se son troppo poche prima della selezionata, mostro le prime 6
			if ($begin < 1)
				 $begin = 1;
			// Se son troppo poche dopo la selezionta mostro le ultime 6
			if (($begin+6) > $numPagine)
				 $begin = $numPagine-6;

			for ($i = $begin;$i <= ($begin+6); $i++)
			{
				 if ($i != $begin)
						$out .= ',';
				 if ($i == $selezionata)
				 {
						// Se la pagina è selezionata non mostro il link e la metto in grassetto
						$out .= ' <b>'.$i.'</b> ';
				 }
				 else
						$out .= ' <a href="'.$pagina.'?pag='.$i.$post.'">'.$i.'</a> ';
			}

			// Verifico se alla fine del ciclo ho ancora pagine da mostrare
			if (($begin+6) < $numPagine)
				 $out .= '<a href="'.$pagina.'?pag='.$numPagine.$post.'">&gt</a>';
	 }
	 else
	 {
			// Posso mostrarle tutte
			for ($i = 1;$i <= $numPagine; $i++)
			{
				 if ($i != 1)
						$out .= ' , ';
				 if ($i == $selezionata)
				 {
						// Se la pagina è selezionata non mostro il link e la metto in grassetto
						$out .= '<b>'.$i.'</b>';
				 }
				 else
						$out .= '<a href="'.$pagina.'?pag='.$i.$post.'">'.$i.'</a>';
			}
	 }

	 $out .= ' di '.$numPagine.', '.$num.' record';
	 return $out;
}

if ($_GET['mode'] == '')
	$_GET['mode'] = 'winner';
if ($_GET['mode'] == 'winner')
{
	$sql = " SELECT ".USERS.".id as idUser,username,".USERS.".punti,".USERS.".posiz as posizione ,".USERS.".numVillaggi ";
	$sql .= " FROM ".USERS." WHERE ".USERS.".idAlleanza = ".(int)$winAlly['id'];
	$sql .= " ORDER BY posiz ";
	$stats = $db->getData($sql);

	$smarty->assign("stats",$stats);
	$smarty->assign('paginazione','');
	$smarty->assign('winner',true);
}
elseif (($_GET['mode'] == 'user') || ($_GET['mode'] == 'ricerche') || ($_GET['mode'] == 'esercito') || ($_GET['mode'] == 'att') || ($_GET['mode'] == 'dif'))
{
	$numPerPage = 20;

	$field = 'posiz';
	$punti = 'punti';

	if ($_GET['mode'] == 'ricerche')
	{
		$field = 'posiz_ricerche';
		$punti = 'p_ricerche';
	}
	elseif ($_GET['mode'] == 'esercito')
	{
		$field = 'posiz_esercito';
		$punti = 'p_esercito';
	}
	elseif ($_GET['mode'] == 'att')
	{
		$field = 'posiz_att';
		$punti = 'p_att';
	}
	elseif ($_GET['mode'] == 'dif')
	{
		$field = 'posiz_dif';
		$punti = 'p_dif';
	}

	if ($_GET['pag'] == '') $_GET['pag'] = 1;

	if ($_GET['nome'] != '')
	{
		// Se sto cercando 1 dato nick..
		$search = $db->query("SELECT id,username,".$field." as posiz FROM ".USERS." WHERE username LIKE '".trim($_GET['nome'])."'",true);
		$smarty->assign('search',$search);
		// Verifico quanti ce ne sono prima di lui per decidere in che pagina è
		// Verifico in che pagina è
		$_GET['pag'] = ceil($search['posiz']/$numPerPage);
	}


	$sql = " SELECT ".USERS.".id as idUser,username,".USERS.".".$punti." as punti,".USERS.".".$field." as posizione ,".USERS.".numVillaggi ,".ALLEANZE.".nome  as alleanza,".ALLEANZE.".id as idAlleanza ";
	$sql .= " FROM ".USERS." ";
	$sql .= " LEFT JOIN ".ALLEANZE." ON ".USERS.".idAlleanza = ".ALLEANZE.".id ";
	$sql .= " ORDER BY ".$field." ";

	// Conto il numero di utenti per calcolare le pagine
	$num = $db->query("SELECT posiz FROM ".USERS." ORDER BY posiz DESC LIMIT 0,1 ",true);
	$post = 'mode='.$_GET['mode'];
	$paginazione = generateLink($num['posiz'],'end.php',$post,$numPerPage,$_GET['pag']);

	$inizio = (($_GET['pag']-1)*$numPerPage);
	if ($inizio < 0)
		$inizio = 0;
	$sql .= " LIMIT ".$inizio.",".$numPerPage;
	$stats = $db->getData($sql);

	$smarty->assign('paginazione',$paginazione);
	$smarty->assign("stats",$stats);
	$smarty->assign('showUser',true);
}
elseif ($_GET['mode'] == 'ally')
{
	// Ottengo la lista alleanze con il punteggio alleanza
	$sql = "SELECT * FROM ".ALLEANZE." ORDER BY posizAlly ";
	$ally = $db->getData($sql);
	$smarty->assign('alleanze',$ally);

	$smarty->assign('showAlly',true);
}
elseif ($_GET['mode'] == 'villaggi')
{
	$numPerPage = 20;
  if ($_GET['pag'] == '') $_GET['pag'] = 1;

	if ($_GET['nome'] != '')
	{
		// Se sto cercando 1 dato nick..
		$search = $db->query("SELECT id,posiz_vill as posiz,nome FROM ".VILLAGE." WHERE nome LIKE '".trim($_GET['nome'])."'",true);
		$smarty->assign('search',$search);
		// Verifico quanti ce ne sono prima di lui per decidere in che pagina è
		// Verifico in che pagina è
		$_GET['pag'] = ceil($search['posiz']/$numPerPage);
	}


	$sql = " SELECT ".USERS.".id as idUser,username,".VILLAGE.".nome, ".VILLAGE.".dimensione as punti,".VILLAGE.".posiz_vill as posizione ,".ALLEANZE.".nome  as alleanza,".ALLEANZE.".id as idAlleanza ";
	$sql .= " FROM ".USERS." JOIN ".VILLAGE." ON ".USERS.".id = ".VILLAGE.".idUser ";
	$sql .= " LEFT JOIN ".ALLEANZE." ON ".USERS.".idAlleanza = ".ALLEANZE.".id ";
	$sql .= " ORDER BY posiz_vill ";

	// Conto il numero di utenti per calcolare le pagine
	$num = $db->query("SELECT posiz_vill as posiz FROM ".VILLAGE." ORDER BY posiz_vill DESC LIMIT 0,1 ",true);
	$post = 'mode=villaggi';
	$paginazione = generateLink($num['posiz'],'end.php',$post,$numPerPage,$_GET['pag']);

	$inizio = (($_GET['pag']-1)*$numPerPage);
	if ($inizio < 0)
		$inizio = 0;
	$sql .= " LIMIT ".$inizio.",".$numPerPage;
	$stats = $db->getData($sql);

	$smarty->assign('paginazione',$paginazione);
	$smarty->assign("stats",$stats);
	$smarty->assign('showVill',true);
}

$smarty->assign('mode',$_GET['mode']);// Aggiungo le info x il footer

// Aggiungo le info x il footer
footer();

// Mostro a video le informazioni
$smarty->display("end.tpl");
?>
