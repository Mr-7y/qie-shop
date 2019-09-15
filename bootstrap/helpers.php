<?php
function test_helper(){
    return '测试函数';
}
function route_class(){
    return str_replace('.','-',Route::currentRouteName());
}
