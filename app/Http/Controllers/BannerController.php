<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use App\Http\Resources\BannerPreviewResource;
use App\Http\Resources\BannerResource;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Get all active banners (public endpoint)
     */
    public function index(): JsonResponse
    {
        $banners = Banner::active()
            ->orderBy('sort_order')
            ->get();

        return BannerPreviewResource::collection($banners)->response();
    }

    /**
     * Get all banners with pagination (admin endpoint)
     */
    public function list(Request $request): JsonResponse
    {
        Gate::authorize('manage-banners');

        $banners = Banner::orderBy('sort_order')
            ->paginate($request->get('per_page', 10));

        return BannerResource::collection($banners)->response();
    }

    /**
     * Get a single banner by ID
     */
    public function show(Banner $banner): JsonResponse
    {
        Gate::authorize('manage-banners');

        return (new BannerResource($banner))->response();
    }

    /**
     * Create a new banner with image upload
     */
    public function store(StoreBannerRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->storeAs(
                'banners',
                time() . '_' . $request->file('image')->getClientOriginalName(),
                'public'
            );
            $data['image_url'] = asset('storage/' . $path);
        }

        unset($data['image']);
        $data['is_active'] = $data['is_active'] ?? false;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $banner = Banner::create($data);

        return (new BannerResource($banner))
            ->additional(['message' => 'Banner created successfully'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update an existing banner with optional image upload
     */
    public function update(UpdateBannerRequest $request, Banner $banner): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($banner->image_url) {
                Storage::disk('public')->delete(
                    str_replace(asset('storage/'), '', $banner->image_url)
                );
            }

            $path = $request->file('image')->storeAs(
                'banners',
                time() . '_' . $request->file('image')->getClientOriginalName(),
                'public'
            );
            $data['image_url'] = asset('storage/' . $path);
        }

        unset($data['image']);
        $banner->update(array_filter($data, fn($value) => $value !== null));

        return (new BannerResource($banner))
            ->additional(['message' => 'Banner updated successfully'])
            ->response();
    }

    /**
     * Delete a banner and its image
     */
    public function destroy(Banner $banner): JsonResponse
    {
        Gate::authorize('manage-banners');

        if ($banner->image_url) {
            Storage::disk('public')->delete(
                str_replace(asset('storage/'), '', $banner->image_url)
            );
        }

        $banner->delete();

        return response()->json(['message' => 'Banner deleted successfully']);
    }
}
