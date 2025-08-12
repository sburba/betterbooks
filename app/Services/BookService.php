<?php

namespace App\Services;

use App\Models\Book;
use App\Models\PriceUnit;
use Illuminate\Container\Attributes\Singleton;
use Illuminate\Database\Connection;
use Illuminate\Log\LogManager;
use Illuminate\Support\Collection;
use RuntimeException;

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
     * @return Collection[string]
     */
    public function getBookIsbns(string|null $authorNameFilter = null, string|null $categoryFilter = null): Collection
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

        $result = $qb->get();
        $isbns = $result->pluck('isbn');
        return $isbns;
    }


    public function createBook(
        string     $isbn,
        string     $title,
        string     $author_name,
        Collection $category_names,
        int        $price_min_fractional_monetary_unit,
        PriceUnit  $price_unit
    ): Book
    {
        $author_result = $this->db->table('author')->select('id')->where('name', $author_name)->get();
        if ($author_result->count() > 1) {
            $this->log->error("More than one author with the same name", ['author_name' => $author_name]);
            throw new RuntimeException("More than one author with the same name");
        }
        $author_id = null;
        if ($author_result->count() === 0) {
            $author_id = $this->db->table('author')->insertGetId(['name' => $author_name]);
        } else {
            $author_id = $author_result->first()->id;
        }

        $category_ids = [];
        if ($category_names) {
            $categories = $category_names->map(function (string $category_name) {
                return ['name' => $category_name];
            });

            $this->db->table('category')->insertOrIgnore($categories->toArray());
            $category_ids = $this->db->table('category')->select(['id'])->whereIn('id', $category_names)->get()->pluck('id');
        }

        $book_id = $this->db->table('book')->insertGetId([
            'isbn' => $isbn,
            'title' => $title,
            'price_min_fractional_monetary_unit' => $price_min_fractional_monetary_unit,
            'price_unit' => $price_unit,
        ]);

        if ($author_id != null) {
            $this->db->table('book_author')->insert(['book_id' => $book_id, 'author_id' => $author_id]);
        }

        if (!empty($categories)) {
            $book_categories = $category_ids->map(function (int $category_id) use ($book_id) {
                return ['book_id' => $book_id, 'category_id' => $category_id];
            });

            $this->db->table('book_category')->insert($book_categories->toArray());
        }

        return new Book(
            isbn: $isbn,
            title: $title,
            author_names: [$author_name],
            category_names: $category_names->toArray(),
            price_min_fractional_monetary_unit: $price_min_fractional_monetary_unit,
            price_unit: $price_unit
        );
    }
}
