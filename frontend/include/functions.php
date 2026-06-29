<?php
function is_email($email)
{
	return(preg_match("/^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)$|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$/i",$email));
}

// Aggiunge un log con il testo desiderato
function logga($testo,$titolo = '')
{
	global $db;
	if (is_array($testo))	$testo = print_r($testo,true);
	$db->query("INSERT INTO ".LOG." SET id='',time='".time()."', testo='".addslashes($testo)."', titolo='".addslashes($titolo)."'");
}

function debugInfo($testo)
{
	if ($_GET['debug'] == 1)
		echo $testo;
}

function redirect($link)
{
	if (!headers_sent())
		header("location: ".$link);
	echo '<meta http-equiv="REFRESH" content="0; URL='.$link.'">';
	exit;
}

function microtime_float()
{
    list($usec, $sec) = explode(" ", microtime());
    return ((float)$usec + (float)$sec);
}

function footer()
{
	global $time_begin;
	global $smarty;
	global $db;
	global $cache;
	global $noCache;

	$time_end = microtime_float();
	$time = round($time_end - $time_begin,4);
	$smarty->assign("elaborationTime",$time);
	$smarty->assign("numQuery",$db->num_queries);
	$smarty->assign("noCache",$noCache);
	$smarty->assign("cache",$cache);
	$smarty->assign("cacheQuery",$db->cacheQuery);
	$smarty->assign("cookie",$_COOKIE);
}

function createHidden($data)
{
	$hidden = '';
	foreach ($data as $id => $val)
		$hidden .= "<input type='hidden' name='".$id."' value='".$val."'>";
	return $hidden;
}

function inarray($needle, $haystack)
{
	for($i = 0; $i < sizeof($haystack); $i++ )
		if( $haystack[$i] == $needle )
			return true;
	return false;
}

function prettyTime($sec)
{
	$day = floor($sec / (24*3600));
	$hs = floor($sec / 3600 % 24);
	$min = floor($sec  / 60 % 60);
	$seg = floor($sec / 1 % 60);

	$time = '';//la entrada del $time
	if($day != 0){ $time .= $day.'g ';}

	if ($min < 10)
		$min = '0'.$min;
	if ($seg < 10)
		$seg = '0'.$seg;

	$time .= $hs.':'.$min.':'.$seg;
	return $time;

	if($hs != 0){ $time .= $hs.'h ';}
	if($min != 0){ $time .= $min.'m ';}
	$time .= $seg.'s';

	return $time;// "[[[0d] 0h] 0m] 0s"
}
function prettyNumber($num, $decimals=0, $dec_point=',', $thousands_sep='.')
{
	if ($decimals == -1)
	{
		if (preg_match('/\.\d+/', $num))
			return number_format($num) . preg_replace('/.*(\.\d+).*/', '$1', $num);
		else
			return number_format($num);
	}
	else
		return number_format($num, $decimals, $dec_point, $thousands_sep);
}

$cache = 0;
$noCache = 0;
function cache()
{
	global $cache;
	$cache++;
}

function noCache()
{
	global $noCache;
	$noCache++;
}

function printr($dato,$descrizione = '',$hidden = false)
{
	if ($hidden)
		echo "<!-- ";

	if ($descrizione != '')
		echo '<br>'.$descrizione;
	echo '<pre>';
	print_r($dato);
	echo '</pre>';

	if ($hidden)
		echo "-->";
}

function isSetID($val)
{
	if (($val != '0') && ($val != '') && ($val != '-1') && ($val != '- Seleziona -'))
		return true;
	else
		return false;
}

function getIp()
{
  if (!empty($_SERVER['HTTP_CLIENT_IP']))
    return $_SERVER['HTTP_CLIENT_IP'];
  elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
    return $_SERVER['HTTP_X_FORWARDED_FOR'];
  else
    return $_SERVER['REMOTE_ADDR'];
}

function stats_action($act = '',$extra = '')
{
	global $masterLogin;
	global $db;
	
	$sid = session_id();
	$ref = addslashes($_SESSION['ref']);
	$ip = getIp();
	$old = $db->query("SELECT id FROM stats_banner WHERE sid = '".addslashes($sid)."'",true);
		
	if ($act == 'register')
	{
		// Verifico se sono schedato, se non lo sono, creo uno nuovo 'direct'
		if ($extra == '') $extra = $masterLogin->user['id'];
		if ($old['id'] == '')
			$db->query("INSERT INTO stats_banner SET sid = '".addslashes($sid)."' , idUser = ".(int)$extra.", banner = 'direct', data = '".time()."', status='R', ref='".$ref."' , ip = '".$ip."'");
		else
			$db->query("UPDATE stats_banner SET idUser = ".(int)$extra." , status='R' WHERE id = ".(int)$old['id']);
	}
	elseif ($act == 'view')
	{
		// Verifico se ho un refer, se non ho refer non lo aggiungo
		// Se ho un qualche refer, vedo se è già inserito nel db
		if (($old['id'] == '') && ($_GET['ref'] != ''))
			$db->query("INSERT INTO stats_banner SET sid = '".addslashes($sid)."' , idUser = ".(int)$masterLogin->user['id'].", banner = '".addslashes($_GET['ref'])."', data = '".time()."', status='V', ref='".$ref."' , ip = '".$ip."'");
	}
	elseif ($act == '')
	{
		// Faccio un updete se l'old esiste già
		$db->query("UPDATE stats_banner SET lastUpdate = ".time()." WHERE id = ".(int)$old['id']);
	}
}
?>
