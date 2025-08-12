<?php

namespace App\Http\Controllers;

use App\Http\Responses\IsbnListResponse;
use App\Services\CategoryService;

class CategoryController
{
    public function __construct(private readonly CategoryService $categoryService)
    {
    }

    public function getCategories()
    {
        $categories = $this->categoryService->getCategories();

        return response(["categories" => $categories], 200);
    }
}
