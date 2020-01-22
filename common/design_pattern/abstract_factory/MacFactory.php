<?php

namespace common\design_pattern\abstract_factory;


class MacFactory implements AbstractFactory
{

    public function CreateComputer()
    {
        return new MacComputer();
    }

    public function CreatePad()
    {
        return new MacPad();
    }

}


?>