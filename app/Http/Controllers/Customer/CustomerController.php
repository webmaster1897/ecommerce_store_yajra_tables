<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\WPIC\Category;
use App\Models\WPIC\Products;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct(protected ProductRepositoryInterface $pr)
    {
        $this->pr = $pr;
    }

    public function index()
    {
        $categories = \App\Models\WPIC\Category::all();

        return view('backend.user.customer', compact('categories'));
    }
    public function getProducts()
    {
        $products = $this->pr->getAllProducts();
        Log::info($products->toArray());
        return response()->json(['status' => true, 'data' => $products,]);
    }



   public function productsDataTable(Request $request)
    {
        $query = $this->pr->getProductsQuery();
 
        return DataTables::eloquent($query)
            ->addColumn('category_name', function (Products $product) {
                return $product->category->name ?? '-';
            })
            ->addColumn('action', function (Products $product) {
                return '
                    <button type="button" class="btn btn-sm btn-primary edit_btn" data-id="'.$product->id.'">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger delete_btn" data-id="'.$product->id.'">Delete</button>
                ';
            })
            // 'category_name' isn't a real column on products_wpic, so tell
            // DataTables how to sort/filter it via the relation.
            ->orderColumn('category_name', function ($query, $order) {
                $query->join('category_wpic', 'category_wpic.id', '=', 'products_wpic.category_id')
                    ->orderBy('category_wpic.name', $order)
                    ->select('products_wpic.*');
            })
            ->filterColumn('category_name', function ($query, $keyword) {
                $query->whereHas('category', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            // Global search across name, sku, and category name together.
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value');
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('products_wpic.name', 'like', "%{$search}%")
                            ->orWhere('products_wpic.sku', 'like', "%{$search}%")
                            ->orWhereHas('category', function ($cq) use ($search) {
                                $cq->where('name', 'like', "%{$search}%");
                            });
                    });
                }
            }, true)
            ->rawColumns(['action'])
            ->make(true);
    }


    public function uploadProducts(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json([
                'message' => 'No image selected'
            ], 400);
        }
        $image = $request->file('image');
        if ($request->id) {

            $imageName = $request->product_name . '_'
                . $request->sku . '_'
                . $request->category_id
                . '.'
                . $image->getClientOriginalExtension();
        } else {
            $imageName = $request->name . '_'
                . $request->sku . '_'
                . $request->category
                . '.'
                . $image->getClientOriginalExtension();
        }
        // Store inside storage/app/public/images
        $path = $image->storeAs(
            'images',
            $imageName,
            'public'
        );
        return response()->json([
            'message' => 'Uploaded successfully',
            'path' => $path
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'category_id' => [
                'required',
                'exists:category_wpic,id',
            ],
            'sku' => [
                'required',
                'string',
                'max:255',
            ],

            //         'quantity' => [
            //           'required',
            //             'integer',
            //           'min:0',
            //           ],

            'cost_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],
            'image' => [
                'nullable',
                'string',
            ],
        ]);

        $product = $this->pr->createProduct($validated);

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully.',
            'data' => $product,
        ]);
    }


    public function nextSku($category)
    {
        $category = \App\Models\WPIC\Category::findOrFail($category);

        $prefix = strtoupper(substr($category->name, 0, 3));

        $lastProduct = \App\Models\WPIC\Products::where('category_id', $category->id)
            ->where('sku', 'like', $prefix . '-%')
            ->orderByDesc('id')
            ->first();

        if ($lastProduct) {
            $lastNumber = (int) substr($lastProduct->sku, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $sku = $prefix . '-' . str_pad(
            $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );

        return response()->json([
            'sku' => $sku
        ]);
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'required',
                'exists:category_wpic,id',
            ],

            //  'quantity' => [
            //      'required',
            //      'integer',
            //       'min:0',
            //   ],

            'cost_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'string',
            ],
        ]);

        $product = $this->pr->updateProduct(
            $id,
            $validated
        );

        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully.',
            'data' => $product,
        ]);
    }

    public function destroy($id)
    {
        $this->pr->deleteProduct($id);

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully.',
        ]);
    }


}
