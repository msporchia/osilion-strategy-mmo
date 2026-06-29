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
function smarty_modifier_data($time,$small = false)
{
	if ($small)
		return date("d G:i:s",$time);
	else
		return date("d-m-Y G:i:s",$time);
}
?>
