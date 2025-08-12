<?php

namespace App\Services;

use Illuminate\Container\Attributes\Singleton;
use Illuminate\Database\Connection;
use Illuminate\Log\LogManager;

#[Singleton]
class BookService
{
    private Connection $db;
    private LogManager $log;


    public function __construct(Connection $db, LogManager $log)
    {
        $this->db = $db;
        $this->log = $log;
    }

    /**
     * @param string|null $authorNameFilter
     * @param string|null $categoryFilter
     * @return string[]
     */
    public function getBookIsbns(string|null $authorNameFilter = null, string|null $categoryFilter = null): array
    {
        $qb = $this->db->table('book')->select('isbn')->distinct();
        if ($authorNameFilter !== null) {
            $qb->join('book_author', 'book.id', '=', 'book_author.book_id')
                ->join('author', 'book_author.author_id', '=', 'author.id')
                ->where('author.name', $authorNameFilter);
        }
        if ($categoryFilter !== null) {
            $qb->join('book_category', 'book.id', '=', 'book_category.book_id')
                ->join('category', 'book_category.category_id', '=', 'category.id')
                ->where('category.name', $categoryFilter);
        }

        $this->log->info($qb->toSql());
        $result = $qb->get();
        $isbns = $result->pluck('isbn')->toArray();
        return $isbns;
    }
}
