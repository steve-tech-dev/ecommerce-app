<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    protected $message = 'Insufficient stock available';

    public function __construct(string $productName = '', int $requested = 0, int $available = 0)
    {
        if ($productName) {
            $this->message = "Insufficient stock for {$productName}. Requested: {$requested}, Available: {$available}";
        }
        parent::__construct($this->message, 400);
    }
}
