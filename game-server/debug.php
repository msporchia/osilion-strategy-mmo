<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
echo '<a href="debug.php?mode=clean">Pulisci</a><br>';
if ($_GET['mode'] == 'clean')
{
	$db->query("TRUNCATE TABLE ".DEBUGTRACE);
	redirect('debug.php');
}

$err = $db->getData("SELECT * FROM ".DEBUGTRACE." ORDER BY id DESC LIMIT 0,20");
?>
<style>
	.errore
	{
		background-color:#d7d7d7;
		padding: 5px;
	}
	pre { margin: 2px; }
</style>
<?
echo '<br>';
foreach ((array)$err as $er)
{
	echo "\n".'<div class="errore">';
	echo $er['debug'];
	echo '</div><br>';
}
?>
