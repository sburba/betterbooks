<?php

namespace App\Services;

use Illuminate\Container\Attributes\Singleton;
use Illuminate\Database\Connection;
use Illuminate\Log\LogManager;

#[Singleton]
class CategoryService
{
    private Connection $db;
    private LogManager $log;


    public function __construct(Connection $db, LogManager $log)
    {
        $this->db = $db;
        $this->log = $log;
    }

    /**
     * @return string[]
     */
    public function getCategories(): array
    {
        $result = $this->db->table('category')->select('name')->get();

        return $result->pluck("name")->all();
    }
}
