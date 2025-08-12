<?php

namespace App\Models;

class Book
{
    public function __construct(
        public string    $isbn,
        public string    $title,
        public array     $author_names,
        public array     $category_names,
        public int       $price_min_fractional_monetary_unit,
        public PriceUnit $price_unit)
    {

    }
}
