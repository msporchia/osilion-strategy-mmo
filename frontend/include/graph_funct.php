<?php

function gra_makeParam_bars($graf)
{
	if ($graf['values'] != '')
	{
		$graf['scale'] = gra_autoScale($graf['values']);
		$graf['val'] = gra_makeValue($graf['values']);
		$graf['legenda'] = gra_makeLegenda($graf['values'],$graf['scale']);
		$graf['axis'] = gra_chooseAxis($graf['values']);
	}

	if ($graf['dim'] == '')
	{
		$graf['dim']['x'] = 600;
		$graf['dim']['y'] = 200;
	}
	if ($graf['sfondo'] == '') { $graf['sfondo'] = 'a,s,000000D2|c,lg,50,FFFFFF,0,306CE0,1';  }
	if ($graf['griglia'] == '')
	{
		$graf['griglia']['x'] = sizeof($graf['values'])+1;
    $graf['griglia']['y'] = '5';
	}
	if ($graf['color'] == '') { $graf['color'] = 'FF9900,008000,3072F3,A2C180,3D7930'; }
	
	// &chxl=1:|0-1|1-2|2-3|4-5|5-6|7-8|9-12|
	
	$chart = array();
	$chart['cht'] = 'bvg';
	if ($graf['legenda'] != '') { $chart['chxl'] = $graf['legenda']; }
	$chart['chs'] = $graf['dim']['x'].'x'.$graf['dim']['y'];
	$chart['chxt'] = $graf['axis'];  // Assi visibili
	$chart['chco'] = $graf['color'];
	$chart['chbh'] = 'a';	// Adattamento automatico
	$chart['chd'] = $graf['val'];
	$chart['chf'] = $graf['sfondo'];
	if ($graf['title'] != '')	$chart['chtt'] = $graf['title'];
	
	if ($graf['nomi'] != '')	$chart['chdl'] = gra_makeNomi($graf['nomi']);
	if ($graf['griglia'] != '')	$chart['chg'] = gra_makeGriglia($graf['griglia'],$graf['dim']);
	
	if ($_GET['deb'] == '3')
	{
		printr($chart);
		exit;
	}

	return http_build_query($chart);
}

function gra_makeParam_line($graf)
{
	if ($graf['values'] != '')
	{
		$graf['scale'] = gra_autoScale($graf['values']);
		$graf['val'] = gra_makeValue($graf['values']);
		$graf['legenda'] = gra_makeLegenda($graf['values'],$graf['scale']);
		$graf['axis'] = gra_chooseAxis($graf['values']);
	}

	if ($graf['dim'] == '') { $graf['dim']['x'] = 600; $graf['dim']['y'] = 200; }
	if ($graf['scale'] == '') { $graf['scale']['min'] = 0; $graf['scale']['max'] = 1000; }
	if ($graf['sfondo'] == '') { $graf['sfondo'] = 'a,s,000000D2|c,lg,50,FFFFFF,0,306CE0,1';  }
	if ($graf['spessore'] == '') { $graf['spessore'] = 2; }
	if ($graf['color'] == '') { $graf['color'] = 'FF9900'; }

	if ($graf['griglia'] == '')
	{
		$graf['griglia']['x'] = sizeof($graf['values']);
    $graf['griglia']['y'] = '5';		
	}
		
	$chart = array();
	$chart['cht'] = 'lc';
	$chart['chs'] = $graf['dim']['x'].'x'.$graf['dim']['y'];
	$chart['chds'] = $graf['scale']['min'].','.$graf['scale']['max'];
	$chart['chxr'] = '1,'.$graf['scale']['min'].','.$graf['scale']['max'];
	if ($graf['title'] != '')	$chart['chtt'] = $graf['title'];
	$chart['chd'] = $graf['val'];
	$chart['chf'] = $graf['sfondo'];
	if ($graf['griglia'] != 'none')	$chart['chg'] = gra_makeGriglia($graf['griglia'],$graf['dim']);
	$chart['chls'] = $graf['spessore'];
	$chart['chco'] = $graf['color'];
	$chart['chxt'] = $graf['axis'];  // Assi visibili
	if ($graf['legenda'] != '') { $chart['chxl'] = $graf['legenda']; }

	if ($_GET['deb'] == '3')
	{
		printr($chart);
		exit;
	}

	// $chart['chm'] = 'B,C5D4B5BB,0,0,0'; // Sfondo sotto la linea

	return http_build_query($chart);
}
function gra_makeNomi($nomi)
{
	if (is_array($nomi))
		return implode("|",$nomi);
	else
		return $nomi;
}
function gra_chooseAxis($values)
{
	foreach ((array)$values as $val)
	{
		if (is_array($val))
		{
			if ($val['val2'] == '')
				return 'y,x';
			elseif ($val['nome2'] != '')
				return 'y,x,x';
		}
		else
			return 'y,x';
	}
	return 'y,x';
}
function gra_makeLegenda($values,$scale)
{
	$v1 = array();
	$v2 = array();
	foreach ((array)$values as $id => $val)
	{
		if (is_array($val))
		{
			if ($val['nome'] != '')	$v1[] = $val['nome'];
			else	$v1[] = '';

			if ($val['nome2'] != '') $v2[] = $val['nome2'];
			else	$v2[] = '';
		}
		else
			return '';
	}
	$str = '0:|';
	$numScale = 5;
	$step = ($scale['max']-$scale['min'])/$numScale;
	for ($i = 0; $i <= $numScale; $i++)
		$str .= $scale['min']+$step*$i.'|';
	$str .= '1:|';
	foreach ((array)$v1 as $val1)	$str .= $val1.'|';
	if (sizeof($v2) > 0)
	{
		$str .= '2:|';
		foreach ((array)$v2 as $val2)	$str .= $val2.'|';
	}
	return $str;
}
function gra_makeGriglia($gri,$dim)
{
	$x = 100/($gri['x']-1);
	$y = 100/($gri['y']-1);
	$str = $x.','.$y;
	if (($gri['dot'] == '') || ($gri['dot'])) $str .= ',1,1';
	else $str .= '0,0';
	return $str;
}

function gra_autoScale($values,$margine = 0)
{
	$scale = array();
	foreach ((array)$values as $val)
	{
		if (is_array($val))
			$val = $val['val'];
		if (($scale['min'] > $val) || ($scale['min'] == '')) $scale['min'] = $val;
		if (($scale['max'] < $val) || ($scale['max'] == '')) $scale['max'] = $val;
	}

	$diff = ($scale['max']-$scale['min'])*($margine/100);
	$scale['min'] -= $diff;
	$scale['max'] += $diff;
	return $scale;
}

function gra_makeValue($values)
{
	$chd = 't:';
	$chd2 = '';
	$ch2Ok = false;

	foreach ((array)$values as $val)
	{
		if (is_array($val))
		{
			$chd .= $val['val'].',';
			if ($val['val2'] > 0)	$ch2Ok = true;
			$chd2 .= $val['val2'].',';
		}
		else
			return 't:'.implode(",",$values);
	}
	if ($ch2Ok) return substr($chd, 0, -1).'|'.substr($chd2, 0, -1);
	else	return substr($chd, 0, -1);
}

function gra_makeGraph($graf)
{
	if ($_GET['deb'] == 1)
	{
		printr($graf);
		exit;
	}
	$path = 'http://chart.apis.google.com/chart?chid=' . md5(uniqid(rand(), true)).'&';
	if ($graf['type'] == 'bars')
		$path .= gra_makeParam_bars($graf);
	else
		$path .= gra_makeParam_line($graf);
	
	if ($_GET['deb'] == 2)
	{
		echo getPage($path);
	}
	else
	{
		header('content-type: image/png');
		echo getPage($path);
	}
}

$ch = '';
function getPage($pagina)
{
	global $ch;
	if ($ch == '')
		$ch = curl_init();

	$user_agent = 'Mozilla/5.0 (Windows; U;
		Windows NT 5.1; ru; rv:1.8.0.9) Gecko/20061206 Firefox/1.5.0.9';
	$header = array(
					"Accept: text/xml,application/xml,application/xhtml+xml,
					text/html;q=0.9,text/plain;q=0.8,image/png,*/*;q=0.5",
					"Accept-Language: ru-ru,ru;q=0.7,en-us;q=0.5,en;q=0.3",
					"Accept-Charset: windows-1251,utf-8;q=0.7,*;q=0.7",
					"Keep-Alive: 300");

	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt ($ch, CURLOPT_HTTPHEADER, $header);
	curl_setopt ($ch, CURLOPT_USERAGENT, $user_agent);
	curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
	// curl_setopt ($ch, CURLOPT_POST, 1);
	// curl_setopt ($ch, CURLOPT_POSTFIELDS, '');
	curl_setopt($ch, CURLOPT_URL, $pagina);
	$dati = curl_exec ($ch);
	return $dati;
}
?>
