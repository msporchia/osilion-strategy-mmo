<?php
/**
 * Smarty plugin
 * @package Smarty
 * @subpackage plugins
 */


/**
 * Smarty prettyNumber plugin
 *
 * Type:     modifier<br>
 * Name:     prettyNumber<br>
 * Date:     Feb 24, 2008
 * Purpose:  tranform a number to a well fomatted number
 * Input:    string to transform
 * Example:  {$var|prettyNumber}
 * @version 1.0
 * @param string
 * @param string
 * @return string
 */
function smarty_modifier_prettyNumber($num, $decimals=0, $dec_point=',', $thousands_sep='.')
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

?>
