<?php

namespace App\Http\Controllers;

use App\Exceptions\CouponCodeUnavailableException;
use App\Models\CouponCode;


class CouponCodesController extends Controller
{
    //检查优惠券是否可用
    public function show($code)
    {
        //判断优惠券是否存在
        if (!$record = CouponCode::where('code',$code)->first()){
            throw new CouponCodeUnavailableException('优惠券不存在');
        }

        $record->checkAvailable();
        return $record;
    }

}
