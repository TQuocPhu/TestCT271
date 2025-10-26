<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchController extends Controller
{
    // public function index(Request $request)
    // {
    //     $keyword = $request->input('keyword');

    //     if(!$keyword) {
    //         return redirect()->back()->with('error', 'Vui lòng nhập từ khóa tìm kiếm.');
    //     }


    //     $products = Product::where('name', 'like', "%$keyword%")
    //         ->orWhere('description', 'like', "%$keyword%")
    //         ->paginate(12);


    //     return view('clients.pages.products-search', compact('products', 'keyword'));
    // }

    public function index(Request $request)
    {
        $keyword = trim($request->input('keyword'));

        if (empty($keyword)) {
            return redirect()->back()->with('error', 'Vui lòng nhập từ khóa tìm kiếm.');
        }

        $normalizedKeyword = strtolower(str_replace(' ', '', Str::ascii($keyword)));

        $products = Product::get()->filter(function ($product) use ($normalizedKeyword) {
            $normalizedName = strtolower(str_replace(' ', '', Str::ascii($product->name ?? '')));
            $normalizedDesc = strtolower(str_replace(' ', '', Str::ascii($product->description ?? '')));

            return str_contains($normalizedName, $normalizedKeyword)
                || str_contains($normalizedDesc, $normalizedKeyword);
        });

        $perPage = 12;
        $currentPage = request()->input('page', 1);
        $pagedData = $products->forPage($currentPage, $perPage);
        $paginated = new LengthAwarePaginator(
            $pagedData,
            $products->count(),
            $perPage,
            $currentPage,
            ['path' => url()->current(), 'query' => $request->query()]
        );

        return view('clients.pages.products-search', [
            'products' => $paginated,
            'keyword' => $keyword
        ]);
    }
}
