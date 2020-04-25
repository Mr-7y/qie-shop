<?php

namespace App\Http\Requests;

//use Illuminate\Foundation\Http\FormRequest;

class UserAddressRequest extends Request
{

    public function rules()
    {
        return [
            'province'      => 'required',
            'city'          => 'required',
            'district'      => 'required',
            'address'       => 'required',
            'zip'           => 'required',
            'contact_name'  => 'required',
            'contact_phone' => 'required|max:11|min:11',
        ];
    }

    public function attributes()
    {
        return [
            'province'      => '省',
            'city'          => '城市',
            'district'      => '地区',
            'address'       => '详细地址',
            'zip'           => '邮编',
            'contact_name'  => '姓名',
            'contact_phone' => '电话',
        ];
    }

    public function messages()
    {
        return [
            'contact_phone.max' => '您输入的号码格式不正确',
            'contact_phone.min' => '您输入的号码格式不正确',
        ];
    }
}
