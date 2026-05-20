<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\ProductCategory\StoreProductCategoryRequest;
use App\Http\Requests\ProductCategory\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
use App\Services\ProductCategoryService;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    use ScopesCompany;

    protected $productCategoryService;

    public function __construct(ProductCategoryService $productCategoryService)
    {
        $this->productCategoryService = $productCategoryService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        $productCategories = ProductCategory::where('company_id', $company->id)->paginate(20);
        return view('inventory/product-categories.index', compact('productCategories'));
    }

    public function create()
    {
        
        return view('inventory/product-categories.create');
    }

    public function store(StoreProductCategoryRequest $request)
    {
        $company = $this->currentCompany();
        
        $category = $this->productCategoryService->create($company, $request->validated());
        return redirect()->route('product-categories.index')->with('success', 'Category created successfully');
    }

    public function show(ProductCategory $productCategory)
    {
        
        return view('inventory/product-categories.show', compact('productCategory'));
    }

    public function edit(ProductCategory $productCategory)
    {
        
        return view('inventory/product-categories.edit', compact('productCategory'));
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory)
    {
        
        $this->productCategoryService->update($productCategory, $request->validated());
        return redirect()->route('product-categories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(ProductCategory $productCategory)
    {
        
        $productCategory->delete();
        return redirect()->route('product-categories.index')->with('success', 'Category deleted successfully');
    }
}
