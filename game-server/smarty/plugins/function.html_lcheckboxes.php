<?php

function smarty_function_html_lcheckboxes($params, &$smarty)
{
    require_once $smarty->_get_plugin_filepath('shared','escape_special_chars');

    $name = 'checkbox';
    $values = null;
    $options = null;
    $selected = null;
    $separator = '';
    $labels = true;
    $output = null;

    $extra = '';

    foreach($params as $_key => $_val) {
        switch($_key) {
            case 'name':
            case 'cols':
						case 'options':
						case 'width':
                $$_key = $_val;
                break;

            case 'values':
            case 'output':
                $$_key = array_values((array)$_val);
                break;

            case 'checked':
            case 'selected':
                $selected = array_map('strval', array_values((array)$_val));
                break;

            default:
                if(!is_array($_val)) {
                    $extra .= ' '.$_key.'="'.smarty_function_escape_special_chars($_val).'"';
                } else {
                    $smarty->trigger_error("html_checkboxes: extra attribute '$_key' cannot be an array", E_USER_NOTICE);
                }
                break;
        }
    }

    if (!isset($options) && !isset($values))
        return ''; /* raise error here? */

    settype($selected, 'array');
    $_html_result = array();

    if (isset($options))
		{
        foreach ($options as $_key=>$_val)
            $_html_result[] = smarty_function_html_lcheckboxes_output($name, $_key, $_val, $selected, $extra, $separator, $labels);
    }
		else
		{
        foreach ($values as $_i=>$_key)
				{
            $_val = isset($output[$_i]) ? $output[$_i] : '';
            $_html_result[] = smarty_function_html_lcheckboxes_output($name, $_key, $_val, $selected, $extra, $separator, $labels);
        }
    }

		if ($cols == '')
			$cols = 2;
		if ($width == '')
			$width = '150px';


		$out = '<table>';
		$count = 0;
		$rows = 0;
		foreach ($_html_result as $check)
		{
			if ($count == 0)
				$out .= '<tr>';
			if ($rows == 0)
				$out .= '<td width="'.$width.'">';
			else
				$out .= '<td>';
			$out .= $check;
			$out .= '</td>';
			$count++;
			if ($count == $cols)
			{
				$count = 0;
				$out .= '</tr>';
				$rows++;
			}
		}
		if ($count != 0)
		{
			for ($i = $count; $i < $cols; $i++ )
				$out .= '<td></td>';
			$out .= '</tr>';
		}
		$out .= '</table>';


    return $out;
}

function smarty_function_html_lcheckboxes_output($name, $value, $output, $selected, $extra) {
    $_output = '<label><input type="checkbox" name="'
        . smarty_function_escape_special_chars($name) . '[]" value="'
        . smarty_function_escape_special_chars($value) . '"';

    if (in_array((string)$value, $selected)) {
        $_output .= ' checked="checked"';
    }
    $_output .= $extra . ' />' . $output . '</label>';

    return $_output;
}

?>
