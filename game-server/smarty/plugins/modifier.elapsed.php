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
function smarty_modifier_elapsed($time)
{
	if (strpos($time,'<') === false)
		if ($time == 0)
			return '';
		else
		{
		  $diff = time()-$time;
      if ($diff < 60)
        return 'Pochi secondi';
      
      $min = (int)($diff/60);
      if ($min < 60)
        return $min.' minuti fa';

      $ore = (int)($diff/3600);
      if ($ore < 15)
        return $ore.' ore fa';
        
			if (date('d') == date('d',$time))
        return'Oggi alle '.date('H.i',$time);

			if ((date('d')-1) == date('d',$time))
				return 'Ieri alle '.date('H.i',$time);
      
			elseif ((date('d')-2) == date('d',$time))
				return '2 Giorni fa';
      
			elseif ((date('d')-3) == date('d',$time))
				return '3 Giorni fa';
      
        $giorni = array();
        $giorno = 0;
        $giorni[$giorno++] = 'Domenica';
        $giorni[$giorno++] = 'Luned&igrave;';
        $giorni[$giorno++] = 'Marted&igrave;';
        $giorni[$giorno++] = 'Mercoled&igrave;';
        $giorni[$giorno++] = 'Gioved&igrave;';
        $giorni[$giorno++] = 'Venerd&igrave;';
        $giorni[$giorno++] = 'Sabato';
  
      return $giorni[(int)date('w',$time)].', '.date('d',$time);
		}
	else
		return $time;
}
?>
