<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_code' => 'required|unique:products|max:20',
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|max:100',
            'status' => 'required|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        Product::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully!'
        ]);
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_code' => 'required|max:20|unique:products,product_code,' . $product->id,
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|max:100',
            'status' => 'required|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully!'
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        
        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully!'
        ]);
    }

    // Method untuk DataTables Server-Side
    public function getProductsData()
    {
        $products = Product::select([
            'id',
            'product_code',
            'name',
            'price',
            'stock',
            'category',
            'status',
            'created_at'
        ]);

        return DataTables::of($products)
            ->addColumn('action', function($product) {
                return '
                    <div class="btn-group" role="group">
                        <a href="' . route('products.show', $product->id) . '" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . route('products.edit', $product->id) . '" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="' . $product->id . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->editColumn('price', function($product) {
                return 'Rp ' . number_format($product->price, 0, ',', '.');
            })
            ->editColumn('status', function($product) {
                return $product->status == 'active' 
                    ? '<span class="badge bg-success">Active</span>' 
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->editColumn('created_at', function($product) {
                return $product->created_at->format('d M Y H:i');
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }
}