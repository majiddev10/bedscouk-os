<?php

namespace Space48\ApiLogger\Model;

class Logger extends \Monolog\Logger
{

    public function logBackTrace($delim = "\n")
    {
        if ($json = file_get_contents('php://input')) {
            $this->info('JSON content follows:');
            $this->info($json);
        }

        $dt = debug_backtrace();
        $cs = 'BACKTRACE follows:';
//        $cs .= print_r(array_keys($dt), true);
        foreach ($dt as $t) {
            if (isset($t['file'])) {
                $cs .= $t['file'] . ' line ' . $t['line'] . ' calls ' . $t['function'] . "()" . $delim;
            }
        }
        $this->info($cs);

        if (is_array($_POST) && !empty($_POST)) {
            $this->info('POST content follows:');
            $this->info(print_r($_POST, true));
        }
    }
}
