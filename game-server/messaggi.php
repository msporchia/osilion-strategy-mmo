<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente � loggato
if (!$loginManager->isLogged()) redirect("login.php");

inizializza();
if ($_GET['mode'] == 'ricevuti')
	$_GET['mode'] = 'messaggi';

if ($_GET['mode'] == '') $_GET['mode'] = 'messaggi';

if ($_GET['mode'] == 'ajax')
{
  $ret = array();
  if ($_GET['t'] == 'mid')
  {
    $boxs = Mess::box_mid($_GET['action'],$_GET['idF'],$_GET['id']);
    $smarty->assign('boxs',$boxs);
    if ($_GET['action'] == 'report')
    {
      $html = $smarty->fetch('mess/midRight.tpl');
      $ret['midRight'] = $html;      
    }
    else
    {
      $html = $smarty->fetch('mess/mid.tpl');
      $ret['mid'] = $html;         
    }
  }
  elseif ($_GET['t'] == 'right')
  {
    $box = Mess::box_right($_GET['action'],$_GET['idF'],$_GET['id']);
    $smarty->assign('box',$box);
    if ($box['type'] == 'report')
    {
      $html = $smarty->fetch('mess/report.tpl');
      $ret['report'] = $html; 
      $ret['data'] = $box['report'];
    }
    else
    {
      $html = $smarty->fetch('mess/right.tpl');
      $ret['right'] = $html; 
    }  
  }
  elseif ($_GET['t'] == 'more')
  {
    $box = Mess::more($_GET['action'],$_GET['id'],$_GET['first']);
    $smarty->assign('box',$box); 
    $html = $smarty->fetch('mess/msg.tpl');
    $ret['msgs'] = $html;    
    $ret['first'] = $box['first'];
  }
  elseif ($_GET['t'] == 'reply')
  {
    $info = Mess::send($_GET['action'],$_POST,$_GET['idF'],$_GET['id']);
    $ret['info'] = $info['info'];
    $box = array(); 
    $box['msgs'] = array();
    $box['msgs'][] = $info['msg'];
    $smarty->assign('box',$box); 
    $html = $smarty->fetch('mess/msg.tpl');
    $ret['newMsg'] = $html;   
  }
  elseif ($_GET['t'] == 'new')
  {
    $info = Mess::send($_GET['action'],$_POST,$_GET['idF'],$_GET['id']);
    $ret['info'] = $info['info'];
    $ret['mode'] = $info['mode'];   
    $_GET['id'] = $info['id'];
    
    $boxs = Mess::box_mid($_GET['action'],$_GET['idF'],$_GET['id']);
    $smarty->assign('boxs',$boxs);
    $ret['mid'] = $smarty->fetch('mess/mid.tpl');
    
    $box = Mess::box_right($_GET['action'],$_GET['idF'],$_GET['id']);
    $smarty->assign('box',$box);
    $ret['right'] = $smarty->fetch('mess/right.tpl');
  }
  elseif ($_GET['t'] == 'delTopic')
  {
    $ret = Mess::deleteTopic($_GET['action'],$_GET['id']);
  }
  echo json_encode($ret);
  exit;
}

if (isset($_POST['Invia']))
{
  $info = Mess::send($_GET['mode'],$_POST,$_GET['idF'],$_GET['id']);
  $smarty->assign('msg_info',$info['info']);
}
$boxLeft = Mess::box_left($_GET['mode'],$_GET['idF']);
$smarty->assign('boxLeft',$boxLeft);  
$smarty->assign('mode',$_GET['mode']);
$boxMid = Mess::box_mid($_GET['mode'],$_GET['idF'],$_GET['id']);
$smarty->assign('boxMid',$boxMid);
$boxRight = Mess::box_right($_GET['mode'],$_GET['idF'],$_GET['id']);
$smarty->assign('boxRight',$boxRight);    

// Aggiungo le info x il footer
footer();
$smarty->display("messaggi.tpl");
?>
