
<?php

//观察者
interface IObserver
{

    function update($sender, $msg);

    function getName();
}

//被观察者
interface IObservable
{

    function addObserver($observer);
}

class Software implements IObservable
{

    private $_observers = array();

    public function notify($msg)
    {
        foreach ($this->_observers as $obs)
        {
            $obs->update($this, $msg);
        }
    }

    public function addObserver($observer)
    {
        $this->_observers[] = $observer;
    }

    public function removeObserver(IObserver $observer_name)
    {
        $index = array_search($observer_name, $this->_observers);
        if ($index)
        {
            unset($this->_observers[$index]);
            return;
        }
    }

}

class Computer implements IObserver
{

    public function update($sender, $msg)
    {
        echo$this->getName(),"收到一条推送,",$msg,'<br>' ;
    }

    public function getName()
    {
        return 'Computer';
    }

}

class Phone implements IObserver
{

    public function update($sender, $msg)
    {
         echo$this->getName(),"收到一条推送,",$msg,'<br>' ;
    }

    public function getName()
    {
        return 'Phone';
    }

}
