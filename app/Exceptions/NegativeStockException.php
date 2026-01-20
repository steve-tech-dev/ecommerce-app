<?php

namespace App\Exceptions;

use Exception;

class NegativeStockException extends Exception
{
    public function __construct(string $productName)
    {
        parent::__construct("Stock went negative for product {$productName}. This indicates a data integrity issue.", 500);
    }
}
