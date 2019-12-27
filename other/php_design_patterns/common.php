<?php
/**
 * @param $msg
 */
function the_print($msg)
{
    if (is_array($msg)) {
        var_export($msg);
        echo "<br>";
    } else {
        $msg = str_replace(';', ";\n<br>", $msg);
        $msg = $msg == false ? 'false' : $msg;
        echo "<p style='font-size: 30px'>{$msg}</p>";
    }

}

?>