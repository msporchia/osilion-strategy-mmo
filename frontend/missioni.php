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

function getSelectImg($server,$folder)
{
  // Apro le cartelle dei vari moduli
  $lista = array(); 
  $lista['-1'] = '- Seleziona -';
  $path = '../'.$server.'/missioni/'.$folder;
  $dir = opendir($path);
  while( $file = @readdir($dir) )
  {
    if (($file != '.') && ($file != '..'))
      $lista[$file] = $file;
  }
  return $lista;
} 
function fixMissioni($missioni)
{
  foreach ((array)$missioni as $id => $miss)
    $missioni[$id] = fixMissione($miss);
  return $missioni;
}
function fixMissione($miss)
{
  $miss['color'] = 'pgreen';
  if ($miss['toUnlock']) $miss['color'] = 'pblu';
  if ($miss['hidden']) $miss['color'] = 'pred';
  return $miss;
}

$smarty->assign('ser',$ser);

// $imgs = getImg($ser['num'],'map');

define('SER_MISS_MAPPA','osilion_'.$ser['num'].'.'.MISS_MAPPA);
define('SER_MISS_MISSIONE','osilion_'.$ser['num'].'.'.MISS_MISSIONE);
define('SER_MISS_PATH','osilion_'.$ser['num'].'.'.MISS_PATH);
define('SER_MISS_STEP','osilion_'.$ser['num'].'.'.MISS_STEP);

if ($_GET['mode'] == 'ajax')
{
  if ($_GET['target'] == 'missione')
  {
    $miss = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$_GET['id'],true);
    $miss = fixMissione($miss);
    $smarty->assign('miss',$miss);
    echo $smarty->display('miss/tip.tpl');
    exit;
  }
  elseif ($_GET['target'] == 'addPremio')
  {
    $smarty->assign('id',$_GET['id']);
    $smarty->display('miss/ajax_premio.tpl'); 
    exit;
  }
  elseif ($_GET['target'] == 'setPremio')
  {
    $smarty->assign('id',$_GET['id']);
    $smarty->assign('sel',$_GET['sel']);
    $smarty->display('miss/ajax_set_premio.tpl'); 
    exit;
  }
  else
  {
    printr($_GET,'get');
  }
  exit;
}

if ($_GET['mode'] == '') $_GET['mode'] = 'menu';
// *** Menu Principale ***
if ($_GET['mode'] == 'menu')
{
  $smarty->assign('mode','menu');
  // Estraggo le mappe attuali per permettere di lavorare su quelle
  $maps = $db->getData('SELECT * FROM '.SER_MISS_MAPPA.' ORDER BY id');
  $smarty->assign('maps',$maps);
   
  // Estraggo le immagini delle varie mappe per crearne un altra
  $smarty->assign('immagini',getSelectImg($ser['num'], 'map'));
} 

// *** Creazione di una nuova mappa ***
if ($_GET['mode'] == 'addMap')
{
  if ($_POST['nome'] == '')
    redirect('/'.$ser['num'].'/missioni.html');
  $sql = 'INSERT INTO '.SER_MISS_MAPPA.' SET ';
  $sql .= ' nome = "'.$_POST['nome'].'"';
  $sql .= ' , immagine = "'.$_POST['immagine'].'"';
  $sql .= ' , x = "'.(int)$_POST['x'].'"';
  $sql .= ' , y = "'.(int)$_POST['y'].'"';
  $db->query($sql);
  
  $id = $db->getLastId(SER_MISS_MAPPA);
  redirect('/'.$ser['num'].'/missioni.html?mode=editMap&id='.$id);
}

// *** Elimino una mappa, e di conseguenza missioni e step ad esso connesse **
if ($_GET['mode'] == 'deleteMap')
{
  // Elimino la mappa
  $db->query('DELETE FROM '.SER_MISS_MAPPA.' WHERE id = '.(int)$_GET['id']);
  // Estraggo tutte le missioni di questa mappa
  $miss = $db->getData('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$_GET['id']);
  foreach ((array)$miss as $mis)
  {
    if (isSetID($miss['id']))
    {
      // Elimino tutti gli step legati a questa missione
      $db->query('DELETE FROM '.SER_MISS_STEP.' WHERE idMissione = '.(int)$miss['id']);     
      // Elimino tutti i path legati a questa missione
      $db->query('DELETE FROM '.SER_MISS_PATH.' WHERE idFrom = '.(int)$miss['id'].' || idTo = '.(int)$miss['id']);      
    }
  }
  // Elimino tutte le missioni di questa mappa
  $db->query('DELETE FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$_GET['id']);
  redirect('/'.$ser['num'].'/missioni.html');
}

// *** Modifica di una mappa + visione missioni mappa ***
if ($_GET['mode'] == 'editMap')
{
  if (isset($_POST['Modifica']))
  {
    $sql = 'UPDATE '.SER_MISS_MAPPA.' SET ';
    $sql .= ' nome = "'.$_POST['nome'].'"';
    $sql .= ' , immagine = "'.$_POST['immagine'].'"';
    $sql .= ' , x = "'.(int)$_POST['x'].'"';
    $sql .= ' , y = "'.(int)$_POST['y'].'"';
    $sql .= ' WHERE id = '.(int)$_GET['id'];
    $db->query($sql);
  } 
  // Estraggo i dettagli della mappa in oggetto
  $map = $db->query('SELECT * FROM '.SER_MISS_MAPPA.' WHERE id = '.(int)$_GET['id'],true);
  // Estraggo le immagini delle varie mappe per crearne un altra
  $smarty->assign('immagini',getSelectImg($ser['num'], 'map'));
  // Estraggo tutte le missioni di questa mappa
  $miss = $db->getData('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$map['id']);
  $smarty->assign('map',$map);
  $smarty->assign('missioni',fixMissioni($miss));
  $smarty->assign('mode','editMap');
}

// *** Creo una nuova missione ***
if ($_GET['mode'] == 'addMission')
{
  $sql = 'INSERT INTO '.SER_MISS_MISSIONE.' SET ';
  $sql .= ' nome = "'.$_POST['nome'].'"';
  $sql .= ' , punti = '.(int)$_POST['punti'];
  $sql .= ' , testo = "'.addslashes($_POST['testo']).'"';
  $sql .= ' , x = '.(int)$_POST['x'];
  $sql .= ' , y = '.(int)$_POST['y'];
  $sql .= ' , toUnlock = '.(int)$_POST['toUnlock'];
  $sql .= ' , hidden = '.(int)$_POST['hidden'];
  $sql .= ' , idMappa = '.(int)$_POST['idMappa'];
  $db->query($sql);
  
  $id = $db->getLastId(SER_MISS_MISSIONE);
  redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$id);
}

// *** Modifica di una missione ***
if ($_GET['mode'] == 'edit')
{
  if (isset($_POST['Modifica']))
  {
    $sql = 'UPDATE '.SER_MISS_MISSIONE.' SET ';
    $sql .= ' nome = "'.$_POST['nome'].'"';
    $sql .= ' , punti = '.(int)$_POST['punti'];
    $sql .= ' , testo = "'.$_POST['testo'].'"'; 
    $sql .= ' , x = '.(int)$_POST['x'];
    $sql .= ' , y = '.(int)$_POST['y'];
    $sql .= ' , toUnlock = '.(int)$_POST['toUnlock'];
    $sql .= ' , hidden = '.(int)$_POST['hidden'];
    $sql .= ' WHERE id = '.(int)$_GET['id'];
    $db->query($sql);
  }
  // Estraggo la missione attuale
  $miss = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$_GET['id'],true);
  // Estraggo anche le altre missioni per questa mappa
  $missioni = $db->getData('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$miss['idMappa']);
  $missioni = fixMissioni($missioni);
  // Devo estrarre anche i dettagli della mappa per capire quale mappa mostrare
  $map = $db->query('SELECT * FROM '.SER_MISS_MAPPA.' WHERE id = '.(int)$miss['idMappa'],true);
  $smarty->assign('map',$map);
  $smarty->assign('missAtt',$miss);
  $smarty->assign('missioni',$missioni);
  $smarty->assign('mode','edit');
  
  // Estraggo tutti i path per questa missione
  $paths = $db->getData('SELECT * FROM '.SER_MISS_PATH.' WHERE idTo = '.(int)$miss['id'].' || idFrom = '.(int)$miss['id']);
  foreach ((array)$paths as $id => $path)
  {
    if (($path['idTo'] == 0) || ($path['idFrom'] == 0))
      $path['miss'] = 'Base PG';
    elseif ($path['idTo'] != $miss['id'])
    {
      $mi = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$path['idTo'],true);
      $path['miss'] = $mi['nome'];
    }
    else
    {
      $mi = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$path['idFrom'],true);
      $path['miss'] = $mi['nome'];      
    }
    $paths[$id] = $path;
  }
  $smarty->assign('paths',$paths);
  
  // Estraggo tutti gli step
  $steps = $db->getData('SELECT * FROM '.SER_MISS_STEP.' WHERE idMissione = '.(int)$miss['id'].' ORDER BY num');
  $smarty->assign('steps',$steps);
  
  // Estraggo tutti i dati per gli step
  $smarty->assign('bg_image',getSelectImg($ser['num'], 'bg'));
  $smarty->assign('pg_image',getSelectImg($ser['num'], 'pg'));
}

// *** Creazione di un Path ***
if ($_GET['mode'] == 'addPath')
{
  if (isset($_POST['Salva']))
  {
    $sql = 'INSERT INTO '.SER_MISS_PATH.' SET ';
    $sql .= ' idFrom = '.(int)$_GET['idMissione'].' , idTo = '.(int)$_POST['idTo'];
    $sql .= ', steps = "'.addslashes($_POST['steps']).'"';
    $db->query($sql);
    redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$_GET['idMissione']);
  }
  // Estraggo la missione attuale
  $miss = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$_GET['idMissione'],true);
  // Estraggo anche le altre missioni per questa mappa
  $missioni = $db->getData('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$miss['idMappa']);
  $missioni = fixMissioni($missioni);
  // Devo estrarre anche i dettagli della mappa per capire quale mappa mostrare
  $map = $db->query('SELECT * FROM '.SER_MISS_MAPPA.' WHERE id = '.(int)$miss['idMappa'],true);
  $smarty->assign('map',$map);
  $smarty->assign('missAtt',$miss);
  $smarty->assign('missioni',$missioni);
  $smarty->assign('mode','addPath');
  
  // Estraggo tutti i dati per gli step
  $tMiss = array();
  $tMiss[0] = '- Base PG -';
  foreach ((array)$missioni as $mis)
    if ($mis['id'] != $miss['id'])
      $tMiss[$mis['id']] = $mis['nome'];
  $smarty->assign('tMiss',$tMiss);
}

// *** Modifica di un Path pre-esistente ***
if ($_GET['mode'] == 'editPath')
{
  $path = $db->query('SELECT * FROM '.SER_MISS_PATH.' WHERE id = '.(int)$_GET['id'],true);
  
  if (isset($_POST['Salva']))
  {
    $sql = 'UPDATE '.SER_MISS_PATH.' SET ';
    $sql .= 'idFrom = '.(int)$_POST['idFrom'];
    $sql .= ' , idTo = '.(int)$_POST['idTo'];
    $sql .= ', steps = "'.addslashes($_POST['steps']).'"';
    $sql .= ' WHERE id = '.(int)$_GET['id'];
    $db->query($sql);
    redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$_GET['idMissione']);
  }

  // Estraggo la missione attuale
  $miss = $db->query('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE id = '.(int)$_GET['idMissione'],true);
  // Estraggo anche le altre missioni per questa mappa
  $missioni = $db->getData('SELECT * FROM '.SER_MISS_MISSIONE.' WHERE idMappa = '.(int)$miss['idMappa']);
  $missioni = fixMissioni($missioni);
  // Devo estrarre anche i dettagli della mappa per capire quale mappa mostrare
  $map = $db->query('SELECT * FROM '.SER_MISS_MAPPA.' WHERE id = '.(int)$miss['idMappa'],true);
  $smarty->assign('map',$map);
  $smarty->assign('missAtt',$miss);
  $smarty->assign('missioni',$missioni);
  $smarty->assign('mode','editPath');
  $smarty->assign('path',$path);
  
  // Estraggo tutti i dati per gli step
  $tMiss = array();
  $tMiss[0] = '- Base PG -';
  foreach ((array)$missioni as $mis)
    $tMiss[$mis['id']] = $mis['nome'];
  $smarty->assign('tMiss',$tMiss);
  
}

// *** Eliminazione di un Path ***
if ($_GET['mode'] == 'deletePath')
{
  $db->query('DELETE FROM '.SER_MISS_PATH.' WHERE id = '.(int)$_GET['id']);
  redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$_GET['idMissione']);
}

// *** Aggiunta di un nuovo step ***
if ($_GET['mode'] == 'addStep')
{
  $info = array();
  $info['premio'] = array();
  foreach ((array)$_POST['premio'] as $premio)
    $info['premio'][] = $premio;
  $info = json_encode($info);

  $sql = 'INSERT INTO '.SER_MISS_STEP.' SET ';
  $sql .= ' nome = "'.$_POST['nome'].'"';
  $sql .= ' , num = "'.(int)$_POST['num'].'"';
  $sql .= ' , idMissione = "'.(int)$_POST['idMissione'].'"';
  $sql .= ' , testo = "'.$_POST['testo'].'"';
  $sql .= ' , info = "'.addslashes($info).'"';
  $sql .= ' , bg_image = "'.$_POST['bg_image'].'"';
  $sql .= ' , bg_self = '.(int)$_POST['bg_self'];
  $sql .= ' , bg_pg = "'.$_POST['bg_pg'].'"';
  $db->query($sql);
  
  //$id = $db->getLastId(SER_MISS_STEP);
  redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$_POST['idMissione']);
}

// *** Eliminazione di uno step ***
if ($_GET['mode'] == 'deleteStep')
{
  $db->query('DELETE FROM '.SER_MISS_STEP.' WHERE id = '.(int)$_GET['id']);
  redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$_GET['idMissione']);  
}

// *** Modifica di uno step ***
if ($_GET['mode'] == 'editStep')
{
  // Estraggo i dettagli dello step
  $step = $db->query('SELECT * FROM '.SER_MISS_STEP.' WHERE id = '.(int)$_GET['id'],true);

  if (isset($_POST['Modifica']))
  {
    $info = array();
    $info['premio'] = array();
    foreach ((array)$_POST['premio'] as $premio)
      $info['premio'][] = $premio;
    $info = json_encode($info);
  
    $sql = 'UPDATE '.SER_MISS_STEP.' SET ';
    $sql .= ' nome = "'.$_POST['nome'].'"';
    $sql .= ' , num = "'.(int)$_POST['num'].'"';
    $sql .= ' , testo = "'.$_POST['testo'].'"';
    $sql .= ' , info = "'.addslashes($info).'"';
    $sql .= ' , bg_image = "'.$_POST['bg_image'].'"';
    $sql .= ' , bg_self = '.(int)$_POST['bg_self'];
    $sql .= ' , bg_pg = "'.$_POST['bg_pg'].'"';
    $sql .= ' WHERE id = '.(int)$_GET['id'];
    printr($_POST,'post');
    printr($sql,'sql');
    exit;
    $db->query($sql);

    redirect('/'.$ser['num'].'/missioni.html?mode=edit&id='.$step['idMissione']);  
  }
  // Estraggo tutti i dati per gli step
  $smarty->assign('bg_image',getSelectImg($ser['num'], 'bg'));
  $smarty->assign('pg_image',getSelectImg($ser['num'], 'pg'));
  $smarty->assign('mode','editStep');
  $smarty->assign('step',$step);
}


// Mostro la pagina di presentazione
$smarty->display("missioni.tpl");
?>
