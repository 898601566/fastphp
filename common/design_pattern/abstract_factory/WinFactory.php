<?php

namespace common\design_pattern\abstract_factory;

class WinFactory implements AbstractFactory
{

    public function CreateComputer()
    {
        return new WinComputer();
    }

    public function CreatePad()
    {
        return new WinPad();
    }

}

?>