<?php

namespace App\Http\Controllers;


use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private readonly BookService $bookService)
    {
    }

    public function getIsbns(Request $request)
    {
        $request->validate(['author' => 'string|max:255', 'category' => 'string|max:255']);

        $author = $request->query('author');
        $category = $request->query('category');
        $isbns = $this->bookService->getBookIsbns(authorNameFilter: $author, categoryFilter: $category);

        return response(["isbns" => $isbns], 200);
    }
}
