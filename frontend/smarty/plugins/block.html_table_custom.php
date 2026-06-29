<?php
function smarty_block_html_table_custom($params, $content, &$smarty,&$repeat)
{
    static $loop = array();
    static $count = 0;

    if (!isset($params['loop']))
    {
        $smarty->trigger_error("html_table_custom: missing 'loop' parameter");
        return;
    }

    $valori = $params['loop'];
    $cols = 3;
    if ($params['cols'] != '')
        $cols = $params['cols'];

    $output = '';

    // se è il primo giro, aggiungo il contatore ad ogni cosa
    if (!isset($content))
    {
        $loop = array();
        $count = 0;
        foreach ($valori as $key => $val)
            $loop[$key] = $val;
    }

    // Ciclo per i valori dati in input
    if (list($key, $item) = each($loop))
    {
        $smarty->assign($params['name'],$item);
        $repeat = true;
    }
    else
        $repeat = false;

    if (isset($content))
    {
        if ($count % $cols == 0)
            $output .= '<tr>';
        $output .= ' '.$content;

        if ($count % $cols == ($cols-1))
            $output .= '</tr>';

        $count++;
    }

    if (!$repeat)
        if ($count % $cols != 0)
        {
            for ($count = $count%$cols; $count < $cols; $count++)
                $output .= '<td></td>';
            $output .= '</tr>';
        }
    return $output;
}


/* vim: set expandtab: */
?>
