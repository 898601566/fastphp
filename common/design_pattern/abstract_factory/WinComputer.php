<?php

namespace common\design_pattern\abstract_factory;


class WinComputer extends Computer
{

    public function __toString()
    {
        return __CLASS__ . "<br>";
    }

}


?>