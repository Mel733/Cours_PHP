<?php
class Equipment
{
    public $name;
    public $ref;
    public $available = true;
    public $borrowerName;
    public $borrowerPhone;
    public $borrowerBirthDate;

    function __construct($name, $ref)
    {
        $this->name = $name;
        $this->ref = $ref;
    }

    function borrow($who, $phone, $birth)
    {
        $this->available = false;
        $this->borrowerName = $who;
        $this->borrowerPhone = $phone;
        $this->borrowerBirthDate = $birth;
        echo "<p>Equipment " . $this->name . " borrowed by " . $who . "</p>";
    }

    function getDuration()
    {
        return 7;
    }
}

class Computer extends Equipment
{
    public $os;

    function __construct($name, $ref, $os)
    {
        $this->name = $name;
        $this->ref = $ref;
        $this->os = $os;
    }

    function getDuration()
    {
        return "14";
    }
}

class Projector extends Equipment
{
    public $lumens;

    function __construct($name, $ref, $lumens)
    {
        $this->name = $name;
        $this->ref = $ref;
        $this->lumens = $lumens;
    }
}

class Microphone extends Equipment
{
    public $wireless;

    function __construct($name, $ref, $wireless)
    {
        $this->name = $name;
        $this->ref = $ref;
        $this->wireless = $wireless;
    }

    function getDuration()
    {
        return 3;
    }

    function isAvailable()
    {
        return $this->available && $this->checkBattery();
    }
}