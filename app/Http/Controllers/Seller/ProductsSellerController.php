<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;
use Yajra\DataTables\Facades\DataTables;

class ProductsSellerController extends Controller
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

            $data = Product::where('seller_id', Auth::user()->profileSeller->id)->latest()->get(); // k cần truy vấn lồng, lấy sản phẩm thuộc seller này

            return Datatables::of($data)
                ->addIndexColumn() // đánh số tự động từ 1
                ->addColumn('category_id', function($row){
                    return $row->category->name;
                })
                ->addColumn('price', function($row){
                    return number_format($row->selling_price, 0, '', '.').'đ';
                })
                ->addColumn('action', function($row){
                    $btn =  '<a href="'.route('productSeller.index').'/' . $row->id.'" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="View" class="view btn btn-info btn-sm viewProduct" style="margin-right: 8px; border-radius: 15px;"><i class="fa fa-eye" aria-hidden="true"></i><b> Xem</b></a>'; //dùng id này để sửa

                    $btn = $btn. '<a href="'.route('productSeller.index').'/' . $row->id.'/edit" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Edit" class="edit btn btn-primary btn-sm editProduct" style="margin-right: 8px; border-radius: 15px;"><i class="fa fa-pencil-square-o" aria-hidden="true"></i><b> Sửa</b></a>'; //dùng id này để sửa

                    return $btn.'<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteProduct" style="border-radius: 15px;"><i class="fa fa-trash" aria-hidden="true"></i><b> Xóa</b></a>'; //dùng id này để xóa
                })
                ->rawColumns(['category_id','price','action'])
                ->make();
        }
        return view('seller.products.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        //trang view edit -> đừng có truyền tham số id get
        $seller = Seller::where(['user_id'=>Auth::user()->id])->first();
        return view('seller.products.addProduct', compact('seller'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // custom lỗi
        $messages = [
            'name.required' => 'Tên sản phẩm không được để trống',
            'qty.required' => 'Số lượng không được để trống',
            'description.required' => 'Mô tả không được để trống',
            'original_price.required' => 'Giá gốc không được để trống',
            'selling_price.required' => 'Giá sau khi giảm không được để trống'
        ];
        $rules = [
            'name' => 'required',
            'qty' => 'required',
            'description' => 'required',
            'original_price' => 'required',
            'selling_price' => 'required',
        ];

        // check input
        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()){
            return redirect()->back()->withInput()->with('error', $validator->errors()->first());

        }

//        //thêm sql post
//        $category = Category::findOrFail($request->input('category_id'))->first();
//        if($category){
////            $user = User::findOrFail(Auth::user()->id);
////            $seller = Seller::where(['user_id'=>Auth::user()->id])->first();
//            $product = $category->products()->create([
//                'category_id'=> $request->input('category_id'),
//                'seller_id' => $request->input('seller_id'),
//                'name' => $request->input('name'),
////                'slug' => Str::slug($request->input('slug')),
//                'brand' => $request->input('brand'),
//                'qty'=> $request->input('qty'),
//                'description' => Purifier::clean($request->input('description'),'youtube'), // chống xss
//                'original_price'=> $request->input('original_price'),
//                'selling_price'=> $request->input('selling_price'),
//                'status' => $request->input('status') ? '1' : '0',
//                'trending' => $request->input('trending') ? '1' : '0',
//                'meta_keywords' => $request->input('meta_keywords')
//            ]);
//            if($request->hasFile('image')){
//                $uploadPath = 'assets/uploads/product/';
//                $i = 1;
//                foreach ($request->file('image') as $imageFile){
//                    $extension = $imageFile->getClientOriginalExtension();
//
//                    $fileName = date('YmdHis').$i++ . "." . $extension;
//
//                    $imageFile->move($uploadPath, $fileName);
//                    $finalImagePathName = $uploadPath.$fileName;
//
//                    // them vao db
//                    $product->productImages()->create([
//                        'product_id' =>$product->id,
//                        'image' => $finalImagePathName
//                    ]);
//                }
//            }else{
//                $product->productImages()->create([
//                    'product_id' =>$product->id,
//                    'image' => 'img/giftbox.png'
//                ]);
//            }
//
//            if($request->input('colors')){
//                foreach ($request->input('colors')as $key => $color){
//                    $product->productColors()->create([
//                        'product_id' => $product->id,
//                        'color_id' => $color,
//                        'qty' => $request->input('colorquantity')[$key] ?? 0, // mac dinh la 0
//                    ]);
//                }
//            }
//            return redirect()->route('productSeller.index')->with('success', 'Cập nhật sản phẩm thành công!');
//
//        }else{
//            return redirect()->back()->with('error', 'Không tìm thấy sản phẩm với Id này');
//        }
        // cần lưu các name của các radio về 1 array để đưa vào csdl !!!
        $attributes_checkbox = $request->attribute;
        $attributes_radio = [];
        $name_product = $request->input('name');

        if($request->dimension){
            $dimension = $request->dimension;
            $attributes_radio[] = $dimension;
            $name_product .= ' '. $request->name_dimension;
        }
        if($request->memory){
            $memory = $request->memory;
            $attributes_radio[] = $memory;
            $name_product .= ' '.$request->name_memory;
        }
        if($request->volume){
            $volume = $request->volume;
            $attributes_radio[] = $volume;
            $name_product .= ' '.$request->name_memory;
        }
        $attributes_arr = [];
        if ($attributes_checkbox && $attributes_radio)
            $attributes_arr = array_merge($attributes_checkbox, $attributes_radio);
        elseif ($attributes_checkbox)
            $attributes_arr = $attributes_checkbox;
        elseif ($attributes_radio)
            $attributes_arr = $attributes_radio;

        $category = Category::findOrFail($request->input('category_id'))->first();
        if($category){
            $product = Product::create([
                'seller_id' => Auth::user()->profileSeller->id,
                'category_id'=> $request->input('category_id'), // phải giống vs select?
                'name'=>$request->input('name'),
                'tittle' => Purifier::clean($name_product), // hiển thị dưới dạng html
                'brand' => $request->input('brand'),
                'qty'=> $request->input('qty'),
                'attributes' => json_encode($attributes_arr), // dua ve json
                'description' => Purifier::clean($request->input('description'),'youtube'), // chống xss
                'original_price'=> $request->input('original_price'),
                'selling_price'=> $request->input('selling_price'),
                'status' => $request->input('status') ? '1' : '0',
                'trending' => $request->input('trending') ? '1' : '0',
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

            return redirect()->route('productSeller.index')->with('success', 'Cập nhật sản phẩm thành công!');

        }else{
            return redirect()->back()->with('error', 'Không thể thêm sản phẩm này.');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show($id)
    {
        //
        $product = Product::where('id',$id)->first();
        $attributes = json_decode($product->attributes ?? '');

        $attributes_name = [];

        if($attributes != ''){
            foreach ($attributes as $attr){
                $attributes_filter = Attribute::where(['id'=>$attr,'status' => '1'])->get();
                if($attributes_filter){
                    $attributes_name[] = $attributes_filter[0]->name;
                }
            }
        }
        return view('seller.products.showProduct',compact('product', 'attributes','attributes_name'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(int $product_id) //Product $product
    {
        //
        /// get data from db
        $product = Product::findOrFail($product_id);
        return view('seller.products.editProduct',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $product_id)
    {
        //
//        $product = Category::findOrFail($request->input('category_id'))->products()->where('id',$product_id)->first();
//        if($product){
//            $product->update([
//                'category_id'=> $request->input('category_id'), // phải giống vs select?
//                'name' => $request->input('name'),
////                'slug' => Str::slug($request->input('slug')),
//                'brand' => $request->input('brand'),
//                'qty'=> $request->input('qty'),
//                'description' => Purifier::clean($request->input('description'),'youtube'), // chống xss
//                'original_price'=> $request->input('original_price'),
//                'selling_price'=> $request->input('selling_price'),
//                'status' => $request->input('status') ? '1' : '0',
//                'trending' => $request->input('trending') ? '1' : '0',
//                'meta_keywords' => $request->input('meta_keywords')
//            ]);
//            if($request->hasFile('image')){
//
//                $uploadPath = 'assets/uploads/product/';
//                $i = 1;
//                foreach ($request->file('image') as $imageFile){
//                    $extension = $imageFile->getClientOriginalExtension();
//
//                    $fileName = date('YmdHis').$i++ . "." . $extension;
//
//                    $imageFile->move($uploadPath, $fileName);
//                    $finalImagePathName = $uploadPath.$fileName;
//
//                    // them vao db
//                    $product->productImages()->create([
//                        'product_id' =>$product->id,
//                        'image' => $finalImagePathName
//                    ]);
//                }
//            }
//            if($request->input('colors')){
//                foreach ($request->input('colors')as $key => $color){
//                    $product->productColors()->create([
//                        'product_id' => $product->id,
//                        'color_id' => $color,
//                        'qty' => $request->input('colorquantity')[$key] ?? 0, // mac dinh la 0
//                    ]);
//                }
//            }
//            return redirect()->back()->with('success', 'Cập nhật sản phẩm thành công!');
//
//        }else{
//            return redirect()->back()->with('error', 'Không tìm thấy sản phẩm với Id này');
//        }
        // custom lỗi
        $messages = [
            'name.required' => 'Tên sản phẩm không được để trống',
            'qty.required' => 'Số lượng không được để trống',
            'description.required' => 'Mô tả không được để trống',
            'original_price.required' => 'Giá gốc không được để trống',
            'selling_price.required' => 'Giá sau khi giảm không được để trống'
        ];
        $rules = [
            'name' => 'required',
            'qty' => 'required',
            'description' => 'required',
            'original_price' => 'required',
            'selling_price' => 'required',
        ];

        // check input
        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()){
            return redirect()->back()->with('error', $validator->errors()->first());

        }

        // cần lưu các name của các radio về 1 array để đưa vào csdl !!!
        $attributes_checkbox = $request->attribute;
        $attributes_radio = [];
        $name_product = $request->input('name');

        if($request->dimension){
            $dimension = $request->dimension;
            $attributes_radio[] = $dimension;
            $name_product .= ' '. $request->name_dimension;
        }
        if($request->memory){
            $memory = $request->memory;
            $attributes_radio[] = $memory;
            $name_product .= ' '.$request->name_memory;
        }
        if($request->volume){
            $volume = $request->volume;
            $attributes_radio[] = $volume;
            $name_product .= ' '.$request->name_memory;
        }

        $attributes_arr = [];
        if ($attributes_checkbox && $attributes_radio)
            $attributes_arr = array_merge($attributes_checkbox, $attributes_radio);
        elseif ($attributes_checkbox)
            $attributes_arr = $attributes_checkbox;
        elseif ($attributes_radio)
            $attributes_arr = $attributes_radio;

        $product = Category::findOrFail($request->input('category_id'))
            ->products()->where('id',$product_id)->first();
        if($product){
            $product->update([
                'category_id'=> $request->input('category_id'), // phải giống vs select?
                'name'=>$request->input('name'),
                'tittle' => Purifier::clean($name_product), // hiển thị dưới dạng html
                'brand' => $request->input('brand'),
                'qty'=> $request->input('qty'),
                'attributes' => json_encode($attributes_arr), // dua ve json
                'description' => Purifier::clean($request->input('description'),'youtube'), // chống xss
                'original_price'=> $request->input('original_price'),
                'selling_price'=> $request->input('selling_price'),
                'status' => $request->input('status') ? '1' : '0',
                'trending' => $request->input('trending') ? '1' : '0',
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
    public function destroy(int $product_id) //Product $product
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
