<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\VerificationCodeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Overtrue\EasySms\EasySms;

class VerificationCodesController extends Controller
{

    public function store(VerificationCodeRequest $request,EasySms $easySms)
    {
//        return $this->response->array(['test_message' => '检查短信接口是否正常']);

//        $captchaData = \Cache::get($request->captcha_key);
//
//        if (!$captchaData) {
//            return $this->response->error('图片验证码已失效', 422);
//        }
//
//        if (!hash_equals(Str::lower($captchaData['code']), Str::lower($request->captcha_code))) {
//            // 验证错误就清除缓存
//            \Cache::forget($request->captcha_key);
//            return $this->response->errorUnauthorized('验证码错误');
//        }


//        $phone = $captchaData['phone'];
          $phone = $request->phone;
        if (!app()->environment('production')) {
            $code = '1234';
        } else {
            // 生成4位随机数，左侧补0
            $code = str_pad(random_int(1, 9999), 4, 0, STR_PAD_LEFT);

            try {
                //腾讯云的短信配置
                $result = $easySms->send($phone, [
                    'content'  =>  "",
                    'template' => 601968,
                    'data' => [
                    'code' => $code
                ],
                ]);
            } catch (\GuzzleHttp\Exception\ClientException $exception) {
                $response = $exception->getResponse();
                $result = json_decode($response->getBody()->getContents(), true);
                return $this->response->errorInternal($result['msg'] ?? '短信发送异常');
            }
        }
        /*
         * 生成4位随机码,用 easySms 发送短信到用户手机
         * 发送成功后，生成一个 key，在缓存中存储这个 key 对应的手机以及验证码，10分钟过期
         */

        $key = 'verificationCode_'.str_random(15);
        //10min过期
        $expiredAt = now()->addMinutes(10);
        // 缓存验证码 10分钟过期。
        \Cache::put($key, ['phone' => $phone, 'code' => $code], $expiredAt);
        // 清除图片验证码缓存
//        \Cache::forget($request->captcha_key);

        return $this->response->array([
            'key' => $key,
            'expired_at' => $expiredAt->toDateTimeString(),
        ])->setStatusCode(201);
    }





}
