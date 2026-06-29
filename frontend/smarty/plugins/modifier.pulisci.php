<?php
/**
 * Smarty plugin
 * @package Smarty
 * @subpackage plugins
 */


/**
 * Smarty indent modifier plugin
 *
 * Type:     modifier<br>
 * Name:     indent<br>
 * Purpose:  indent lines of text
 * @link http://smarty.php.net/manual/en/language.modifier.indent.php
 *          indent (Smarty online manual)
 * @author   Monte Ohrt <monte at ohrt dot com>
 * @param string
 * @param integer
 * @param string
 * @return string
 */
function smarty_modifier_pulisci($stringa)
{
    $stringa = trim($stringa);
    $stringa = str_replace("&","e",$stringa);
   	$stringa = str_replace("à","a",$stringa);
   	$stringa = str_replace("è","e",$stringa);
    $stringa = str_replace("é","e",$stringa);
    $stringa = str_replace("ò","o",$stringa);
    $stringa = str_replace("ù","u",$stringa);
    $stringa = str_replace("ì","i",$stringa);
    $stringa = ereg_replace("[^A-Za-z0-9]", "_", $stringa);
    $stringa = ereg_replace("_{1,}", "_", $stringa);
    if(substr($stringa, 0, 1)=="_"){$stringa=substr($stringa, 1);}
    if(substr($stringa, -1, 1)=="_"){$stringa=substr($stringa, 0,strlen($stringa)-1);}
    return $stringa;
}

?>
