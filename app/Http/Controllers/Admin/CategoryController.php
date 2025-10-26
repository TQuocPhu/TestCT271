<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        return view('admin.pages.categories', compact('categories'));
    }

    public function showFormAddCategory()
    {
        return view('admin.pages.categories-add');
    }

    public function addCategory(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {  //hasFile(name của input file)
            $imagePath = $request->file('image');
            $fileName = now()->timestamp . '_' . uniqid() . '.' . $imagePath->getClientOriginalExtension();
            $imagePath = $imagePath->storeAs('uploads/categories', $fileName, 'public'); //lưu vào thư mục categories trong public
        }
        // else {
        //     $imageName = null; 
        // or set a default image name/path
        // }

        // Create a new category (assuming you have a Category model)
        Category::create([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')), // Tạo slug từ name
            'description' => $request->input('category-description'),
            'image' => $imagePath,
        ]);

        // Trả về trang thêm danh mục với thông báo thành công
        return redirect()->route('admin.categories.add')->with('success', 'Thêm danh mục sản phẩm thành công!');
    }

    public function updateCategory(Request $request)
    {
        try {
            $category = Category::findOrFail($request->category_id);
            if (!$category) {
                return response()->json([
                    'status' => false,
                    'message' => 'Danh mục sản phẩm không tồn tại',
                ], 404);
            }

            $category->name = $request->name;
            $category->description = $request->description;

            if ($request->hasFile('image')) {
                if ($category->image) {
                    //Xóa ảnh cũ
                    Storage::disk('public')->delete($category->image);
                }

                $imagePath = $request->file('image');
                $fileName = now()->timestamp . '_' . uniqid() . '.' . $imagePath->getClientOriginalExtension();
                $imagePath = $imagePath->storeAs('uploads/categories', $fileName, 'public'); //lưu vào thư mục categories trong public

                $category->image = $imagePath;
            }

            $category->save();

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật danh mục thành công!',
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image' => $category->image ? asset('storage/' . $category->image) : null,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Đã có lỗi xảy ra, vui lòng thử lại sau!',
            ], 500);
        }
    }

    public function deleteCategory(Request $request)
    {
        try {
            $category = Category::findOrFail($request->category_id);

            if (!$category) {
                return response()->json([
                    'status' => false,
                    'message' => 'Danh mục không tồn tại.',
                ], 404);
            }

            //xóa ảnh nếu tồn tại
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->delete();

            return response()->json([
                'status' => true,
                'message' => 'Xóa danh mục thành công',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra trong quá trình xử lý. Vui lòng thực hiện lại sau.',
            ], 500);
        }
    }
}
