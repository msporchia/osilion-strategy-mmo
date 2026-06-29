<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/missione.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("/");
if ($_SESSION[SERVERNAME]['sitter']) redirect("/");


if ($_GET['mode'] == 'ajax')
{
  $ret = array();
  if ($_GET['target'] == 'missione')
  {
    $miss = Missione::getDetailMiss($loginManager->user['id'],$_GET['id']);
    $smarty->assign('miss',$miss);
    echo $smarty->display('miss/tip.tpl');
    exit;
  }
  json_encode($ret); 
  exit;
}


inizializza();
$idUser = $loginManager->user['id'];

if ($_GET['mode'] == 'start')
{
  $info = Missione::startMission($idUser, $_GET['id']);
  if ($info !== true)
    $smarty->assign('info',$info);
  else
    redirect('missione.php');
}
elseif ($_GET['mode'] == 'procedi')
{
  $info = Missione::nextStep($idUser,$_GET['param']);
  if ($info !== true)
    $smarty->assign('info',$info);
  else
    redirect('missione.php');
}

// Devo sapere se ho già iniziato 1 missione o meno
$status = Missione::getStatus($idUser);
$smarty->assign('status',$status);
if (!isSetID($status['idMissione']))
{
  $smarty->assign('mode','scelta');
  $miss = Missione::getMission($idUser);
  $smarty->assign('missioni',$miss);
}
else
{
  // Estraggo i dati dello step attuale
  $smarty->assign('mode','step');
  $step = Missione::getStep($idUser);
  $smarty->assign('step',$step);
}


// Aggiungo le info x il footer
footer();

$smarty->display("missione.tpl");
?>
