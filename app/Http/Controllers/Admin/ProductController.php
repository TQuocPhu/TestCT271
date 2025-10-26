<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Colors\Rgb\Channels\Red;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with('category', 'images')->get();
        $categories = Category::all();
        return view('admin.pages.products', compact('products', 'categories'));
    }

    public function showFormAddProduct()
    {
        $categories = Category::all();
        return view('admin.pages.product-add', compact('categories'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $slug = Str::slug($request->name . '-' . time());

        //tạo product
        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock ?? 0,
            'unit' => $request->unit ?? "kg",
            'status' => "in_stock",
        ]);

        //Product Images
        //handle more img
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = 'uploads/products/' . $imageName; //đường dẫn tương đối: uploads/products/tên file

                //resize
                $manager = new ImageManager(new Driver());
                $resizeImage = $manager->read($image)
                    ->cover(600, 600)
                    ->encode();

                Storage::disk('public')->put($path, $resizeImage); //đường dẫn trên vào thư mục public => storage/public/path.

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }
        $product->save();

        toastr()->success('Sản phẩm đã được thêm thành công!');
        return redirect()->route('admin.product.add');
    }

    public function updateProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        try {
            $product = Product::findOrFail($request->product_id);
            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock ?? 0,
                'unit' => $request->unit ?? 'kg',
                'status' => ($request->stock ?? 0) > 0 ? 'in_stock' : 'out_of_stock',
            ]);

            if ($request->hasFile('images')) {
                //Xóa ảnh cũ
                $oldImages = ProductImage::where('product_id', $product->id)->get();

                foreach ($oldImages as $image) {
                    if (Storage::disk('public')->exists($image->image)) {
                        Storage::disk('public')->delete($image->image);
                    }
                    $image->delete();
                }

                //Them anh moi
                //handle more img

                foreach ($request->file('images') as $image) {
                    $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $path = 'uploads/products/' . $imageName; //đường dẫn tương đối: uploads/products/tên file

                    //resize
                    $manager = new ImageManager(new Driver());
                    $resizeImage = $manager->read($image)
                        ->cover(600, 600)
                        ->encode();

                    Storage::disk('public')->put($path, $resizeImage); //đường dẫn trên vào thư mục public => storage/public/path.

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $path,
                    ]);
                }
            }
            return response()->json([
                'status' => true,
                'message' => 'Cập nhật sản phẩm thành công!',
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'unit' => $product->unit,
                    'status' => $product->status,
                    'category_name' => $product->category->name,
                    'images' => $product->images->map(fn($img) => asset('storage/'. $img->image)),
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra, vui lòng thử lại sau!',
            ]);
        }
    }

    public function deleteProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        foreach($product->images as $image)
        {
            Storage::disk('public')->delete($image->image);
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Xóa sản phẩm thành công.',
        ]);
    }
}
