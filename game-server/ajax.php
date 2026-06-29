<?php
header('charset=utf-8');
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

// Verifico se l'utente è loggato
if (!$loginManager->isLogged()) redirect("login.php");

function highlight($find_text, $text) {
  return preg_replace("/($find_text)/i", '<b>$1</b>', $text);
}

if ($_GET['mode'] == 'username')
{
	if ($_GET['value'] != '') $_POST['value'] = $_GET['value'];
	$limit = 20;
	$nome = $_POST['value'];
	if (strlen($_POST['value']) <= 1)
  {
    echo utf8_encode('<ul><li class="noclick" val="-1">..Inserisci più caratteri..</li></ul>');
    exit;
  }
	
	$sql = "SELECT ".USERS.".username,".ALLEANZE.".nome as ally ";
	$sql .= " FROM ".USERS." LEFT JOIN ".ALLEANZE." ON ".USERS.".idAlleanza = ".ALLEANZE.".id ";
	$sql .= " WHERE (".USERS.".username LIKE '%".$nome."%' || ".ALLEANZE.".nome LIKE '".$nome."%')";
  // Escludo me stesso
  $sql .= " && ".USERS.".id != ".(int)$loginManager->user['id'];
  if ($_GET['filter'] == 'no_ally')
  {
    // in questo caso devo escludere chi è in alleanza con me
    if ($loginManager->user['idAlleanza'] > 0)
      $sql .= " && (".USERS.".idAlleanza != ".(int)$loginManager->user['idAlleanza'].")";
  }
  elseif ($_GET['filter'] == 'ally_ally')
  {
    // in questo caso devo prendere tutti quelli della mia alleanza + gli alleati della mia alleanza
    if ($loginManager->user['idAlleanza'] == 0)
    {
      echo '<ul><li class="noclick" val="-1">.. Non sei in nessuna alleanza ..</li></ul>';
      exit;      
    }
    else
    {
      $sqlAll = "SELECT idAlleanza1,idAlleanza2 FROM ".ALL_DIPLOMAZIA." WHERE ";
			$sqlAll .= " ( idAlleanza1 = ".$loginManager->user['idAlleanza']." || idAlleanza2 = ".$loginManager->user['idAlleanza']." ) ";
			$sqlAll .= " && ( tipo = 'alleanza' )";
      $alle = $db->getData($sqlAll);
      $idAlly = '';
      $idAllys = array();
      foreach ((array)$alle as $all)
        if ($all['idAlleanza1'] != $loginManager->user['idAlleanza'])
          $idAllys[] = $all['idAlleanza1'];
        else
          $idAllys[] = $all['idAlleanza2'];
      if (sizeof($idAllys) > 0) $idAlly = implode(",",$idAllys);
			
      $sql .= " && (";
      $sql .= " (".USERS.".idAlleanza = ".(int)$loginManager->user['idAlleanza'].")";
      if ($idAlly != '') $sql .= " || (".USERS.".idAlleanza IN (".$idAlly."))";
      $sql .= " ) ";
    }
  }
	$sql .= " ORDER BY ".USERS.".username ";
	$sql .= " LIMIT 0,".($limit+1);
	$data = $db->getData($sql);
	
	$nome = stripslashes($nome);
	
	echo '<ul>';
	$count = 0;
	foreach ((array)$data as $dat)
	{
		$count++;
		if ($count < $limit)
		{
			if ($dat['ally'] == '') echo '<li val="'.$dat['username'].'">NoAlly - '.highlight($nome,$dat['username']).'</li>';
			else echo '<li val="'.$dat['username'].'">'.highlight($nome,$dat['ally']).' - '.highlight($nome,$dat['username']).'</li>';	
		}
	}
	if (sizeof($data) >= $limit)	echo '<li class="noclick" val="-1">...</li>';
  if ($count <= 0)
  {
    if ($_GET['filter'] != '')
      echo '<li class="noclick" val="-1">..Nessun player valido trovato per <strong>'.$nome.'</strong>..</li>';
    else
      echo '<li class="noclick" val="-1">..Nessun player trovato per <strong>'.$nome.'</strong>..</li>';
  }
  //echo '<li class="noclick" val="-1">'.$sql.'</li>';
	echo '</ul>';
}
?>
