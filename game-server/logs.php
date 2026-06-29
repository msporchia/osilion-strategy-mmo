<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
echo '<a href="logs.php?mode=clean">Pulisci</a><br>';
if ($_GET['mode'] == 'clean')
{
	$db->query("TRUNCATE TABLE ".LOG);
	$db->query("TRUNCATE TABLE ".DEBUGTRACE);
	redirect('logs.php');
}
$err = $db->getData("SELECT * FROM ".LOG." ORDER BY id DESC LIMIT 0,20");
?>
<style>
	.errore
	{
		background-color:#d7d7d7;
		padding: 5px;
	}
	.titolo
	{
		background-color:#999999;
		padding: 5px;
	}
</style>
<?
echo '<br>';
foreach ((array)$err as $er)
{
	echo "\n".'<div class="errore">';
	echo '<div class="titolo">'.date('d-m h:i:s',$er['time']).' - '.$er['titolo'].'</div>';
	echo $er['testo'];
	echo '</div><br>';
}
$err = $db->getData("SELECT * FROM ".DEBUGTRACE." ORDER BY id DESC LIMIT 0,20");
echo '<br>';
foreach ((array)$err as $er)
{
  echo "\n".'<div class="errore">';
  echo '<div class="titolo">'.date('d-m h:i:s',$er['time']).' - '.$er['titolo'].'</div>';
  echo $er['testo'];
  echo '</div><br>';
}
?>