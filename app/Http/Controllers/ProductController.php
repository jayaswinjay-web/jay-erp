<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ScopesCompany;

    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $products = Product::where('company_id', $company->id)->paginate(20);
        return view('inventory/products.index', compact('products'));
    }

    public function create()
    {
        
        return view('inventory/products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $company = $this->currentCompany();
        
        $product = $this->productService->create($company, $request->validated());
        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function show(Product $product)
    {
        
        return view('inventory/products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        
        return view('inventory/products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        
        $this->productService->update($product, $request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    public function lowStock()
    {
        $company = $this->currentCompany();
        
        $products = $this->productService->getLowStockProducts($company);
        return view('inventory/products.low-stock', compact('products'));
    }
}
