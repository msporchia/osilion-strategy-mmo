<?php
/**
 * Smarty plugin
 * @package Smarty
 * @subpackage plugins
 */


/**
 * Smarty prettyTime plugin
 *
 * Type:     modifier<br>
 * Name:     prettyTime<br>
 * Date:     Feb 24, 2008
 * Purpose:  tranform a time to a leggible time
 * Input:    string to transform
 * Example:  {$var|prettyTime}
 * @version 1.0
 * @param string
 * @param string
 * @return string
 */
function smarty_modifier_remaning($time)
{
	if ($time == 0)
		return '';
	else
	{
	
		$rem = $time-time();
		$d = floor($rem/(24*3600));
		$rem -= $d*24*3600;
		$h = floor($rem/3600);
		$rem -= $h*3600;
		$m = floor($rem/60);
		$s = $rem-($m*60);
			
		if ($d > 0)
			return	smarty_modifier_remaning_fixDay($d).', '.smarty_modifier_remaning_fixOre($h);
		if ($h > 0)
			return smarty_modifier_remaning_fixOre($h).', '.smarty_modifier_remaning_fixMin($m);
		if ($m > 0)
			return smarty_modifier_remaning_fixMin($m).', '.smarty_modifier_remaning_fixSec($s);
		return smarty_modifier_remaning_fixSec($s);
	}

}
function smarty_modifier_remaning_fixDay($day)
{
	if ($day == 1)
		return $day.' giorno';
	else
		return $day.' giorni';
}
function smarty_modifier_remaning_fixOre($h)
{
	if ($h == 1)
		return $h.' ora';
	else
		return $h.' ore';

}
function smarty_modifier_remaning_fixMin($m)
{
	if ($m == 1)
		return $m.' minuto';
	else
		return $m.' minuti';
}
function smarty_modifier_remaning_fixSec($s)
{
	if ($s == 1)
		return $s.' secondo';
	else
		return $s.' secondi';
}
?>
