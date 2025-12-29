<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Season;

class ProductController extends Controller
{
    public function products(Request $request)
    {
        $products = Product::Paginate(6);
        $seasons = Season::find($request->season_ids);

        
        return view('products', compact('products', 'seasons'));
    }

    public function create()
    {
        $seasons = Season::all();

        return view('create', compact('seasons'));
    }


    public function store(ProductRequest $request)
    {
        if ($request->input('action') == 'back') {
            return redirect('/products')->withInput();
        }

        // 1. パスを含まない基本データを準備
        $productData = $request->only(['name', 'price', 'description']);

        // 2. ファイルを保存し、パスを取得
        if ($request->hasFile('image')) {
            $imagePath = $request->image->store('img', 'public');
            // 3. データ配列に正しいパスを追加
            $productData['image'] = $imagePath;
        }

        // 4. 正しいデータ配列でレコードを作成
        $product = Product::create($productData);

        // 5. リレーションの保存
        $product->seasons()->sync($request->season_ids);

        return redirect('/products');
    }

    public function search(Request $request)
    {
        $query = Product::query();
        if (!empty($request->keyword)) {
            $query->where('name', 'like', '%' . $request->keyword . '%');};

        if ($request->sort === 'high') {
            $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'low') {
            $query->orderBy('price', 'asc');
        }
        $products = $query->paginate(6);
        return view('products',compact('products'));
    }

    public function detail($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);
        $seasons = Season::all();
        return view('detail', compact('product','seasons'));
    }

    public function update(ProductRequest $request, $productId)
    {
        if ($request->input('action') === 'back') {
            return redirect('/product')->withInput();
        }
       $product = Product::findOrFail($productId);
        $data = $request->only(['name', 'price', 'description']);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('img', 'public');
            $data['image'] = $path;
        }
        $product->update($data);

        if ($request->has('season_ids')) {
            $product->seasons()->sync($request->season_ids);
        } else {
            $product->seasons()->detach();
        }
        return redirect()->route('products.index');
    }
    public function destroy(Request $request)
    {
        Product::find($request->id)->delete();

        return redirect('/products');
    }



}

