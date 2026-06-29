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

function elabora_ipList($dati)
{
  global $db;
  global $ser;
  
  $players = array();
  $users = array();
  $tot = array();
  $nDati = array();
  foreach ($dati as $id => $dat)
  {
    // Estraggo id player e id user
    if ($players[$dat['idPlayer']] == '')
    {
      $play = $db->query("SELECT email,id FROM players WHERE id = ".(int)$dat['idPlayer'],true);
      $players[$dat['idPlayer']] = $play;
    }
    if ($users[$dat['idUser']] == '')
    {
      $ut = $db->query("SELECT us.username,us.id,us.idPlayer FROM osilion_".$ser['num'].".users as us WHERE id = ".(int)$dat['idUser'],true);
      $users[$dat['idUser']] = $ut;
    }
    
    $dat['player'] = $players[$dat['idPlayer']];
    $dat['user'] = $users[$dat['idUser']];
    if ($dat['tempo'] == 0) $dat['tempo'] = 10;   
    $dat['tempo'] = $dat['tempo']*$dat['num'];

    $tot['tempo'][$dat['ip']] += $dat['tempo'];
    $tot['num'][$dat['ip']] += $dat['num'];
    $dati[$id] = $dat;
  }
  foreach ($dati as $id => $dat)
  {
    $dat['perc_num'] = round(($dat['num']/$tot['num'][$dat['ip']])*100);
    
    $dat['perc_tempo'] = round(($dat['tempo']/$tot['tempo'][$dat['ip']])*100);

    $ip = explode(".",$dat['ip']);
    $nDati[$ip[0].'.'.$ip[1].'.'.$ip[2]][$dat['ip']][] = $dat;
  }
  return $nDati;
}

$smarty->assign('ser',$ser);

if ($_GET['mode'] == '') $_GET['mode'] = 'search';
if ($_GET['mode'] == 'search')
{
  $smarty->assign('mode','search');
}

if ($_GET['mode'] == 'username')
{
  // Ricerca per username-email
  $sql = "SELECT us.username , play.email, play.id as idPlayer, us.id as idUser FROM ";
  $sql .= " osilion_".$ser['num'].".users as us LEFT JOIN osilion_users.players as play ON us.idPlayer = play.id ";
  if ($_POST['email'] != '')
  {
    $sql .= " WHERE play.email LIKE '%".$_POST['email']."%'";
    if ($_POST['username'] != '')
      $sql .= " || us.username LIKE '%".$_POST['username']."%'";
  }
  else
  {
    $sql .= " WHERE us.username LIKE '%".$_POST['username']."%'";
  }
  $utenti = $db->getData($sql);
  $smarty->assign('utenti',$utenti);
  $smarty->assign('mode','username');
}
elseif ($_GET['mode'] == 'ip')
{
  // Ricerca per ip
  if ($_GET['ip'] != '') $_POST['ip'] = $_GET['ip'];
  $ip = str_replace('*', '%', $_POST['ip']);
  
  $sql = "SELECT log.idPlayer , log.idUser , log.ip , log.info, AVG(end-time) as tempo, COUNT(*) as num ";
  $sql .= " FROM osilion_".$ser['num'].'.log_login as log WHERE ip LIKE "'.$ip.'"';
  $sql .= " GROUP BY idPlayer,idUser,info ";
  $sql .= " ORDER BY log.ip ";
  $dati = $db->getData($sql);
  
  $dati = elabora_ipList($dati);
  $smarty->assign('dati',$dati);
  $smarty->assign('mode','ip');
  $smarty->assign('ip',$_POST['ip']);
}
elseif ($_GET['mode'] == 'detail_user')
{
  // Mi serve di estrarre tutti gli ip che hanno fatto accesso a questo account, poi li analizzo
  $sql = "SELECT ip FROM osilion_".$ser['num'].".log_login as log WHERE idUser = ".(int)$_GET['id']." && info != 'A' GROUP BY ip ORDER BY end DESC";
  $ips = $db->getData($sql);
  
  $lIp = array();
  foreach ($ips as $ip)
    $lIp[] = "'".$ip['ip']."'";
  
  $dati = array();
  if (sizeof($lIp) > 0)
  {
    $sql = "SELECT log.idPlayer , log.idUser , log.ip , log.info, AVG(end-time) as tempo, COUNT(*) as num ";
    $sql .= " FROM osilion_".$ser['num'].'.log_login as log WHERE ip IN ('.implode(",",$lIp).')';
    $sql .= " GROUP BY idPlayer,idUser,info,ip ";
    $sql .= " ORDER BY log.ip ";
    $dati = $db->getData($sql);  
    $dati = elabora_ipList($dati);
  }
  
  $sql = "SELECT us.*,play.email, play.lastLogin as play_lastLogin,play.register ";
  $sql .= " FROM osilion_".$ser['num'].".users as us LEFT JOIN players as play ON us.idPlayer = play.id ";
  $sql .= " WHERE us.id = ".(int)$_GET['id'];
  $user = $db->query($sql,true);  
  
  $smarty->assign('dati',$dati);
  $smarty->assign('mode','detail_user');
  $smarty->assign('user',$user);
}
elseif ($_GET['mode'] == 'detail_player')
{
  // Mi serve di estrarre tutti gli ip da cui questo account ha fatto accesso
  $sql = "SELECT ip FROM osilion_".$ser['num'].".log_login as log WHERE idPlayer = ".(int)$_GET['id']." && info != 'A' GROUP BY ip ORDER BY end DESC";
  $ips = $db->getData($sql);
  
  $lIp = array();
  foreach ($ips as $ip)
    $lIp[] = "'".$ip['ip']."'";
  
  $dati = array();
  if (sizeof($lIp) > 0)
  {
    $sql = "SELECT log.idPlayer , log.idUser , log.ip , log.info, AVG(end-time) as tempo, COUNT(*) as num ";
    $sql .= " FROM osilion_".$ser['num'].'.log_login as log WHERE ip IN ('.implode(",",$lIp).')';
    $sql .= " GROUP BY idPlayer,idUser,info,ip ";
    $sql .= " ORDER BY log.ip ";
    $dati = $db->getData($sql);  
    $dati = elabora_ipList($dati);
  }
  
  $sql = "SELECT us.*,play.email, play.lastLogin as play_lastLogin,play.register ";
  $sql .= " FROM osilion_".$ser['num'].".users as us LEFT JOIN players as play ON us.idPlayer = play.id ";
  $sql .= " WHERE us.id = ".(int)$_GET['id'];
  $user = $db->query($sql,true);  
  
  $smarty->assign('dati',$dati);
  $smarty->assign('mode','detail_user');
  $smarty->assign('user',$user);  
}

// Mostro la pagina di presentazione
$smarty->display("ip.tpl");
?>
