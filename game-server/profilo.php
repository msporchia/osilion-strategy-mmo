<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("login.php");

if ($_GET['mode'] == 'nome')
{
	header('Content-Type: text/html; charset=UTF-8');
	$db->query("UPDATE ".VILLAGE." SET nome = '".$_POST['value']."' WHERE id = '".$_GET['id']."' && idUser = '".$loginManager->user['id']."'");
	echo $_POST['value'];

	// Verifico se c'era 1 quest da fare
	if ($loginManager->user['quest'] == Q_RINOMINA)
		$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$loginManager->user['id']);
	exit;
}

inizializza();

if ($_GET['mode'] == '')
{
   if ($_GET['idUser'] != '')
      $_GET['mode'] = 'show';
   else
      $_GET['mode'] = 'edit';  
}


if ($_GET['mode'] == 'edit')
{
	// include("fckeditor/fckeditor.php"); 	// FCKEditor, editor evoluto per i testi

	if (isset($_POST['Salva']))
	{
		$info = array();
		// Se devo salvare..
		$sql = " UPDATE ".USERS." SET profilo = \"".$_POST['profilo']."\" WHERE id = '".$loginManager->user['id']."'";
		$db->query($sql);
		// Passo tutti i villaggi e aggiorno il nome
		foreach ((array)$_POST['villaggio'] as $id => $nome)
		{
			// Verifico che sia decente come nome
			if (!preg_match('/^[a-z\d_ ]{3,15}$/i', $nome))
				$info[] = utf8_encode($nome.' non � un nome valido, deve contenere solo lettere,numeri,spazi o _ , essere lungo tra i 3 e i 15 caratteri');
			else
			{
				// Aggiorno il nome del villaggio
				$db->query("UPDATE ".VILLAGE." SET nome = '".addslashes($nome)."' WHERE id = ".(int)$id." && idUser = ".(int)$loginManager->user['id']);
			}
			$db->query("UPDATE ".VILLAGE." SET ordine = '".(int)$_POST['ordine'][$id]."' WHERE id = ".(int)$id." && idUser = ".(int)$loginManager->user['id']);
		}
		$info = implode("<br>",$info);
		$smarty->assign('info',$info);

		// Verifico se c'era 1 quest da fare
		if ($loginManager->user['quest'] == Q_RINOMINA)
			$db->query("UPDATE ".USERS." SET questDone = 1 WHERE id = ".(int)$loginManager->user['id']);
    $loginManager->invalidate($loginManager->user['id']);

	}

	$_GET['idUser'] = $loginManager->user['id'];
	$user = $loginManager->getUserdata($_GET['idUser']);
  if ($user['idAlleanza'] > 0)
  {
    $all = $db->query('SELECT nome FROM '.ALLEANZE.' WHERE id = '.(int)$user['idAlleanza'],true);
    $user['alleanza'] = $all['nome'];
  }
   // Ottengo tutti i villaggi
	$villaggi = $db->getData("SELECT * FROM ".VILLAGE." WHERE idUser = '".(int)$_GET['idUser']."' ORDER BY ordine ");
	$count = 1;
	foreach ((array)$villaggi as $id => $vill)
		$villaggi[$id]['ordine'] = $count++;

	// Segnalo che sono in edit
	$smarty->assign("edit",true);

	// Mostro a video
	$smarty->assign("profilo",$user);
	$smarty->assign("villaggiUtente",$villaggi);
	$smarty->assign("villaggi",$villaggi);
}

if ($_GET['mode'] == 'show')
{
	if (!isSetID($_GET['idUser']))
		redirect("/village.php");
		
	 // Se cerco di mostrare 1 profilo
	 $user = $loginManager->getUserdata($_GET['idUser']);
   if ($user['idAlleanza'] > 0)
   {
     $all = $db->query('SELECT nome FROM '.ALLEANZE.' WHERE id = '.(int)$user['idAlleanza'],true);
     $user['alleanza'] = $all['nome'];
   }
   
	 // Ottengo tutti i villaggi
	 $villaggi = $db->getData("SELECT * FROM ".VILLAGE." WHERE idUser = '".(int)$_GET['idUser']."' ORDER BY ordine ");

	 // Mostro a video
	 $user['profilo'] = $messaggiManager->encode($user['profilo']);
	 $smarty->assign("profilo",$user);
	 $smarty->assign("villaggiUtente",$villaggi);
}

// Aggiungo le info x il footer
footer();

// Mostro a video le informazioni
$smarty->display("profilo.tpl");
?>
