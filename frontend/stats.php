<?php
// Importo tutto quel che mi serve, connessione al db etc
include('common.php');
include('include/timer.php');
include('include/new_stats.php');
include('include/new_graph.php');

if (!$masterLogin->isLogged())
  redirect("/");
if (!$masterLogin->user['admin'] > 0)
	redirect("/");

stats_update('it1');
$smarty->display('stats.tpl');
?>
