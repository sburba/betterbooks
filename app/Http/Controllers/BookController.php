<?php

namespace App\Http\Controllers;


use App\Models\PriceUnit;
use App\Services\BookService;
use Illuminate\Http\Request;
use NumberFormatter;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class BookController extends Controller
{
    private \NumberFormatter $numberFormatter;

    public function __construct(private readonly BookService $bookService)
    {
       $this->numberFormatter = new NumberFormatter("en_GB", NumberFormatter::CURRENCY);
    }

    public function getBooks(Request $request)
    {
        $request->validate(['author' => 'string|max:255', 'category' => 'string|max:255']);

        $author = $request->query('author');
        $category = $request->query('category');
        $isbns = $this->bookService->getBookIsbns(authorNameFilter: $author, categoryFilter: $category);

        return response(["isbns" => $isbns], 200);
    }

    public function createBook(Request $request) {
        $request->validate([
            'isbn' => 'required|string|regex:/^\d{3}-\d{10}/',
            'title' => 'required|string|max:255',
            'category_name' => 'string|max:255',
            'author_name' => 'required|string|max:255',
            'price' => 'required|string|max:255']
        );

        $isbn = $request->input('isbn');
        $title = $request->input('title');
        $category_name = $request->input('category_name');
        $author_name = $request->input('author_name');
        $price = $request->input('price');

        $price_parts = explode(' ', $price);
        if (count($price_parts) != 2) {
            throw new BadRequestException('Price must be formatted like this "18.99 GBP"');
        }
        $price_number = $price_parts[0];
        $price_unit_str = $price_parts[1];
        $price_decimal = $this->numberFormatter->parse("£$price_number");
        if ($price_decimal == false) {
            throw new BadRequestException('Price must be formatted like this "18.99 GBP"');
        }
        $price_min_fractional_monetary_unit = (int)(round($price_decimal * 100));
        if ($price_unit_str != 'GBP') {
            throw new BadRequestException('Price must be in GBP');
        }
        $price_unit = PriceUnit::from($price_unit_str);

        $book = $this->bookService->createBook(
            isbn: $isbn,
            title: $title,
            author_name: $author_name,
            category_names: collect([$category_name]),
            price_min_fractional_monetary_unit: $price_min_fractional_monetary_unit,
            price_unit: $price_unit,
        );

        return response(["book" => $book], 201);
    }
}
