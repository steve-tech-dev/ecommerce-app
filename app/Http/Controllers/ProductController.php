<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductPreviewResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    use AuthorizesRequests;

    /**
     * Get paginated product listing
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::active()
            ->paginate($request->get('per_page', 15));

        return ProductPreviewResource::collection($products)->response();
    }

    /**
     * Get single product detail
     */
    public function show(Product $product): JsonResponse
    {
        return (new ProductResource($product))->response();
    }

    /**
     * List all products for admin with pagination
     */
    public function list(Request $request): JsonResponse
    {
        Gate::authorize('manage-products');

        $products = Product::paginate($request->get('per_page', 15));

        return ProductResource::collection($products)->response();
    }

    /**
     * Create a new product
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    /**
     * Update a product
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return (new ProductResource($product))->response();
    }

    /**
     * Delete a product
     */
    public function destroy(Product $product): JsonResponse
    {
        Gate::authorize('manage-products');

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
