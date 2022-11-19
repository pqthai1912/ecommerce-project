<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;
use Yajra\DataTables\Facades\DataTables;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        //
        if ($request->ajax()) {

            $data = Product::latest()->get();

            return Datatables::of($data)
                ->addIndexColumn() // đánh số tự động từ 1
//                ->addColumn('image', function ($row) {
//                    $url= asset('assets/uploads/category/'.$row->image);
//                    return '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
//                })
//                ->addColumn('image', 'image') //image.blade.php
                ->addColumn('category_id', function($row){
                    return $row->category->name;
                })
                ->addColumn('action', function($row){
                    $btn =  '<a href="'.route('product.index').'/' . $row->id.'" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="View" class="view btn btn-info btn-sm viewProduct">Xem</a>'; //dùng id này để sửa

                    $btn = $btn. '<a href="'.route('product.index').'/' . $row->id.'/edit" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Edit" class="edit btn btn-primary btn-sm editProduct">Sửa</a>'; //dùng id này để sửa

                    return $btn.'<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteProduct">Xóa</a>'; //dùng id này để xóa

                })
                ->rawColumns(['action'])
                ->make();
        }
        return view('admin.products.index');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
//        return view('admin.products.create', compact('categories','brands'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        //
        return view('admin.products.showProduct',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(int $product_id)
    {
        // get data from db
        $categories = Category::all();
        $brands = Brand::all();
//        $colors = Color::where('status','1')->get(); // chỉ lấy những màu đang mở
        $product = Product::findOrFail($product_id);

        $product_color = $product->productColors->pluck('color_id')->toArray(); //Phương pluck thức truy xuất tất cả các giá trị cho một khóa
        $colors = Color::whereNotIn('id', $product_color)->get(); // bỏ đi các màu đã được chọn ra khỏi hàng thêm màu vào sản phẩm
        return view('admin.products.editProduct',compact('categories','brands','colors','product'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, int $product_id)
    {
        //
        $product = Category::findOrFail($request->input('category_id'))->products()->where('id',$product_id)->first();
        if($product){
            $product->update([
                'category_id'=> $request->input('category_id'), // phải giống vs select?
                'name' => $request->input('name'),
//                'slug' => Str::slug($request->input('slug')),
                'brand' => $request->input('brand'),
                'qty'=> $request->input('qty'),
                'description' => Purifier::clean($request->input('description'),'youtube'), // chống xss
                'original_price'=> $request->input('original_price'),
                'selling_price'=> $request->input('selling_price'),
                'status' => $request->input('status') ? '1' : '0',
                'trending' => $request->input('trending') ? '1' : '0',
                'meta_title' => $request->input('meta_title'),
                'meta_keywords' => $request->input('meta_keywords')
            ]);
            if($request->hasFile('image')){

                $uploadPath = 'assets/uploads/product/';
                $i = 1;
                foreach ($request->file('image') as $imageFile){
                    $extension = $imageFile->getClientOriginalExtension();

                    $fileName = date('YmdHis').$i++ . "." . $extension;

                    $imageFile->move($uploadPath, $fileName);
                    $finalImagePathName = $uploadPath.$fileName;

                    // them vao db
                    $product->productImages()->create([
                        'product_id' =>$product->id,
                        'image' => $finalImagePathName
                    ]);
                }
            }
            if($request->input('colors')){
                foreach ($request->input('colors')as $key => $color){
                    $product->productColors()->create([
                        'product_id' => $product->id,
                        'color_id' => $color,
                        'qty' => $request->input('colorquantity')[$key] ?? 0, // mac dinh la 0
                    ]);
                }
            }
            return redirect()->back()->with('success', 'Cập nhật sản phẩm thành công!');

        }else{
            return redirect()->back()->with('error', 'Không tìm thấy sản phẩm với Id này');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $product_id)
    {
        //
        $product = Product::findOrFail($product_id);
        if($product->productImages()){
            foreach ($product->productImages() as $image){
                if(File::exists($image->image)){
                    File::delete($image->image); // xóa file trên hệ thống

                }
            }
        }
        $product->delete();
        return response()->json(['success'=>'Đã xóa sản phẩm này thành công.']);
    }

}
