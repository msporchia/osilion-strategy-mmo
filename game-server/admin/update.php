<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');

$time_begin = microtime_float();

if ($_GET['numPage'] == '')
	$_GET['numPage'] = 0;

if ($_GET['mode'] == '')
{
	$result = $db->query("SELECT id FROM ".VILLAGE." LIMIT ".($_GET['numPage']*100).",100");
	$count = 0;
	while ($vill = $db->fetchrow($result))
	{
		$count++;
		echo $vill['id'].",";
		$resourcesManager->updateProduction($vill['id']);
	}
	if ($count > 0)
		redirect("update.php?numPage=".($_GET['numPage']+1));
}
elseif ($_GET['mode'] == 'counter')
{
	$result = $db->query("SELECT id FROM ".USERS." LIMIT ".($_GET['numPage']*50).",50");
	$count = 0;
	while ($vill = $db->fetchrow($result))
	{
		$count++;
		echo $vill['id'].",";
		$messaggiManager->updateCounter($vill['id']);
	}
	if ($count > 0)
		redirect("update.php?numPage=".($_GET['numPage']+1)."&mode=".$_GET['mode']);
}
elseif ($_GET['mode'] == 'dimensione')
{
	$result = $db->query("SELECT id FROM ".VILLAGE." LIMIT ".($_GET['numPage']*100).",100");
	$count = 0;
	while ($vill = $db->fetchrow($result))
	{
		$count++;
		echo $vill['id'].",";
		$buildManager->updateDimVill($vill['id']);
	}
	if ($count > 0)
		redirect("update.php?numPage=".($_GET['numPage']+1)."&mode=".$_GET['mode']);
}
elseif ($_GET['mode'] == 'alleanza')
{
	$result = $db->query("SELECT id FROM ".ALLEANZE." LIMIT ".($_GET['numPage']*100).",100");
	$count = 0;
	while ($ally = $db->fetchrow($result))
	{
		$count++;
		echo $ally['id'].",";
		$num = $db->query("SELECT COUNT(*) as num FROM ".USERS." WHERE idAlleanza = ".(int)$ally['id'],true);
		$db->query("UPDATE ".ALLEANZE." SET player = ".(int)$num['num']." WHERE id = ".(int)$ally['id']);
		$all_buildManager->updateProdPolvere($ally['id']);
	}
	if ($count > 0)
		redirect("update.php?numPage=".($_GET['numPage']+1)."&mode=".$_GET['mode']);


}

$time_end = microtime_float();
echo "<br><br>Eseguito in:".round($time_end - $time_begin,4);
echo "<br>Numero query:".$db->num_queries;
?>
