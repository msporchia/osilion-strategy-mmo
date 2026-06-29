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
function smarty_modifier_prettyTime($sec)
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
?>
