<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CouponCode;
use Carbon\Carbon;

class CouponCodesController extends Controller
{
    //检查优惠券是否可用
    public function show($code)
    {
        //判断优惠券是否存在
        if (!$record = CouponCode::where('code',$code)->first()){
            abort(404);
        }

        if (!$record->enabled){
            abort(404);
        }

        if ($record->total - $record->used <= 0){
            return response()->json(['msg'=>'优惠券已经用完']);
        }
        //gt 大于   lt 小于
        if ($record->not_before && $record->not_before->gt(Carbon::now())) {
            return response()->json(['msg' => '该优惠券现在还不能使用'], 403);
        }

        if ($record->not_after && $record->not_after->lt(Carbon::now())) {
            return response()->json(['msg' => '该优惠券已过期'], 403);
        }

        return $record;

    }

}
