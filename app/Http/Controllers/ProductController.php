<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

use function Symfony\Component\Clock\now;

class ProductController extends Controller
{
    // public function index(Request $request)
    // {
    //     // If request is AJAX (DataTables)
    //     if ($request->ajax()) {

    //         $products = DB::table('tbl_products as p')
    //             ->join('tbl_product_prices as pp', function ($join) {
    //                 $join->on('p.pro_id', '=', 'pp.pro_id')
    //                     ->where('pp.active', 1);
    //             })
    //             ->select(
    //                 'p.pro_id as id',
    //                 'p.pro_name as name',
    //                 'p.picture as image',
    //                 'pp.price'
    //             )
    //             ->get();

    //         $data = [];

    //         foreach ($products as $product) {
    //             $data[] = [
    //                 'id'    => $product->id,
    //                 'image' => asset($product->image),
    //                 'name'  => $product->name,
    //                 'price' => $product->price,
    //                 'action' => '
    //                 <button class="btn btn-sm btn-warning">Edit</button>
    //                 <button class="btn btn-sm btn-danger">Delete</button>
    //             '
    //             ];
    //         }

    //         return response()->json([
    //             "draw" => intval($request->draw),
    //             "recordsTotal" => count($data),
    //             "recordsFiltered" => count($data),
    //             "data" => $data
    //         ]);
    //     }

    //     // If normal request → return view
    //     $categories = DB::table('tbl_categories')->get();
    //     return view('pages.product', compact('categories'));
    // }



    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = DB::table('tbl_products as p')
                ->leftJoin('tbl_product_prices as pp', function ($join) {
                    $join->on('p.pro_id', '=', 'pp.pro_id')
                        ->where('pp.active', 1);
                })
                ->select(
                    'p.pro_id as id',
                    'p.pro_name as name',
                    'p.picture as image',
                    'pp.price'
                );

            // 🔍 Search functionality
            if ($request->search['value']) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('p.pro_name', 'like', "%{$search}%")
                        ->orWhere('pp.price', 'like', "%{$search}%");
                });
            }

            $products = $query->get();

            $data = [];
            foreach ($products as $product) {
                $data[] = [
                    'id'    => $product->id,
                    'image' => asset($product->image),
                    'name'  => $product->name,
                    'price' => $product->price,
                    'action' => '
                    <button class="btn btn-sm btn-warning">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                '
                ];
            }

            return response()->json([
                "draw" => intval($request->draw),
                "recordsTotal" => DB::table('tbl_products')->count(),
                "recordsFiltered" => count($data),
                "data" => $data
            ]);
        }

        // Normal view
        $categories = DB::table('tbl_categories')->get();
        return view('pages.product', compact('categories'));
    }
    public function store(Request $request)
    {
        // 1️⃣ Validate the request
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|min:2',
            'price'    => 'required|numeric',
            'category' => 'required|string',
            'image'    => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 2️⃣ Handle image upload
        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);

            $imagePath = 'http://127.0.0.1:8000/uploads/products/' . $imageName;
        }

        // 3️⃣ Create Product
        $product = Product::create([
            'pro_name' => $request->name,
            'cat_id'   => $request->category,
            'picture'  => $imagePath   // ✅ FIXED HERE
        ]);

        // 4️⃣ Create Product Price
        ProductPrice::create([
            'pro_id'    => $product->pro_id,
            'emp_id'    => null,
            'price'     => $request->price,
            'datetimes' => now(),
            'active'    => 1
        ]);

        // 5️⃣ Return Response
        return response()->json([
            'status' => true,
            'msg'    => 'Product created successfully.',
            'data'   => $product
        ]);
    }

    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
