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

if ($_GET['mode'] == 'click_banner')
{
	$data = stats_click_banner();
	graph_pie($data);
}
if ($_GET['mode'] == 'iscr_banner')
{
	$data = stats_iscr_banner();
	graph_pie($data);
}
if ($_GET['mode'] == 'punti_banner')
{
	$data = stats_punti_banner($_GET['point']);
	graph_pie($data);
}
if ($_GET['mode'] == 'online_ora')
{
	$data = stats_online_ora($_GET['serv']);
	graph_line($data);
}
if ($_GET['mode'] == 'online_day')
{
	$data = stats_online_day($_GET['serv']);
	graph_line($data);
}
if ($_GET['mode'] == 'accessi')
{
	$data = stats_accessi($_GET['serv']);
	graph_bars($data);
}
?>
