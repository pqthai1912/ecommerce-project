<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SellersController extends Controller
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

            $data = User::select(['id','email','role'])->where('role', '1')->latest()->get(); // bắt buộc phải chọn cột được phép hiển thị hk là hk select dc

            return Datatables::of($data)
                ->addIndexColumn() // đánh số tự động từ 1
                ->addColumn('store', function($row){
                    return $row->profileSeller->store_name ?? 'Chưa cập nhật'; // tên cửa hàng
                })
                ->addColumn('name', function($row){
                    return $row->profileSeller->name ?? 'Chưa cập nhật'; // chủ cửa hàng
                })
                ->addColumn('phone', function($row){
                    return $row->profileSeller->phone ?? 'Chưa cập nhật';
                })
                ->addColumn('action', function($row){ // id lấy trên bảng seller thay vì user
                    return  '<a href="'.route('seller.index').'/' . $row->profileSeller->id.'" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="View" class="view btn btn-primary btn-sm viewProduct">Xem</a>'; //dùng id này để sửa

                }) // mai bắt đầu bổ sung view vs trang cửa hàng
                ->rawColumns(['store','name','phone','action'])
                ->make();
        }

        return view('admin.users.sellerAccount');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
     * @param  \App\Models\Seller  $seller
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show(Seller $seller)
    {
        //
        return view('admin.users.showSeller',compact('seller'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Seller  $seller
     * @return \Illuminate\Http\Response
     */
    public function edit(Seller $seller)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Seller  $seller
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Seller $seller)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Seller  $seller
     * @return \Illuminate\Http\Response
     */
    public function destroy(Seller $seller)
    {
        //
    }
}
