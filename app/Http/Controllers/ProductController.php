<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\EventTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('skin_type')) {
            $query->whereIn('skin_type', [$request->skin_type, 'all']);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        return view('shop.index', [
            'products'   => $query->latest()->paginate(9)->withQueryString(),
            'categories' => Category::all(),
        ]);
    }

    public function show(Product $product)
    {
        EventTracker::track('view_product', [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'category'     => $product->category->name,
        ]);

        $product->load('category', 'reviews.user');
        return view('shop.show', [
            'product' => $product,
            'avg'     => round($product->reviews->avg('rating'), 1),
        ]);
    }

    public function review(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $product->reviews()->create($data + ['user_id' => auth()->id()]);
        EventTracker::track('submit_review', ['product_id' => $product->id, 'rating' => $data['rating']]);

        return back()->with('success', __('Thank you for your review!'));
    }

    public function adminStore(Request $request)
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'skin_type' => 'required|in:all,oily,dry,combination,sensitive',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
        ]);

        $path = $request->file('image')->store('products', 'public');
        unset($data['image']);

        Product::create($data + [
            'slug' => $this->generateUniqueSlug($data['name']),
            'image' => $path,
        ]);

        return back()->with('success', __('Product and picture added successfully.'));
    }

    public function adminUpdate(Request $request, Product $product)
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'skin_type' => 'required|in:all,oily,dry,combination,sensitive',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:2048',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['name'], $product->id);

        if ($request->hasFile('image')) {
            $this->deleteProductImage($product);
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $product->update($data);

        return back()->with('success', __('Product updated successfully.'));
    }

    public function adminDestroy(Product $product)
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $this->deleteProductImage($product);
        $product->delete();

        return back()->with('success', __('Product and picture deleted successfully.'));
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $baseSlug = $slug ?: 'product';
        $number = 1;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug . '-' . $number++;
        }

        return $slug;
    }

    private function deleteProductImage(Product $product): void
    {
        if (!$product->image || str_starts_with($product->image, 'http://') || str_starts_with($product->image, 'https://')) {
            return;
        }

        $path = ltrim($product->image, '/');
        $path = preg_replace('#^(storage/|storage)#', '', $path);
        $path = ltrim($path, '/');

        Storage::disk('public')->delete($path);
    }
}
