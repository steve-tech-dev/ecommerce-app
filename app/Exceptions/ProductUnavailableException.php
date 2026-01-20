<?php

namespace App\Exceptions;

use Exception;

class ProductUnavailableException extends Exception
{
    protected $message = 'Product is no longer available';

    public function __construct(string $productName = '')
    {
        if ($productName) {
            $this->message = "Product {$productName} is no longer available";
        }
        parent::__construct($this->message, 400);
    }
}
