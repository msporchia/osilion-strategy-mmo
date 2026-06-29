<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/avatar.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("/");
if ($_SESSION[SERVERNAME]['sitter']) redirect("/");


if ($_GET['mode'] == 'ajax')
{
  $ret = array();
  if ($_GET['target'] == 'type')
  {
    $smarty->assign('types',Avatar::getTypes($_GET['sex']));
    $ret['types'] = $smarty->fetch('avatar/types.tpl');
    
    $smarty->assign('thumb',Avatar::getThumb($_GET['sex'],$_GET['type']));
    $smarty->assign('unequip',Avatar::unequip($_GET['sex'],$_GET['type']));
    $smarty->assign('type',$_GET['type']);
    $ret['box'] = $smarty->fetch('avatar/thumb.tpl');
  }
  elseif ($_GET['target'] == 'thumb')
  {
    $smarty->assign('thumb',Avatar::getThumb($_GET['sex'],$_GET['type']));
    $ret['box'] = $smarty->fetch('avatar/thumb.tpl');
  }
  elseif ($_GET['target'] == 'save')
  {
    $data = json_decode(stripslashes($_POST['data']),true);
    $ret['info'] = Avatar::save($loginManager->user['id'],$data['sex'],$data['item']);
  }
  echo json_encode($ret);
  exit;
}

$type = $_GET['type'];
$sex = $_GET['sex'];
$sett = array();
if ($type == '') $type = 'maglia';

// Estraggo i dati dell'utente, devo farlo tramite richiesta al db secca
// altrimenti getUserData mi converte tutti i dati in un unico intero per dire che c'è l'avatar o meno
$ut = $db->query('SELECT avatar FROM '.USERS.' WHERE id = '.(int)$loginManager->user['id'],true);
if ($ut['avatar'] != '')
{
  $info = json_decode($ut['avatar'],true);
  if (($sex == '') || ($info['sex'] == $sex))
  {
     // se non richiesto un cambio di sesso
     $sex = $info['sex'];
     $sett['item'] = $info['item'];
  }
}

if ($sex == '') $sex = Avatar::MALE;

$sett['sex'] = $sex;
$sett['type'] = $type;

$smarty->assign('setting',json_encode($sett));

$item = array();
$item['male'] = Avatar::getItem(Avatar::MALE);
$item['female'] = Avatar::getItem(Avatar::FEMALE);
$smarty->assign('items',json_encode($item));

$smarty->assign('types',Avatar::getTypes($sex));
$smarty->assign('thumb',Avatar::getThumb($sex,$type));
inizializza();

// Aggiungo le info x il footer
footer();

$smarty->display("avatar.tpl");
?>
