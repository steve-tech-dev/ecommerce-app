<?php

namespace App\Exceptions;

use Exception;

class EmptyCartException extends Exception
{
    protected $message = 'Cart is empty';

    public function __construct()
    {
        parent::__construct($this->message, 400);
    }
}
