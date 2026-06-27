<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreetingController extends Controller
{
    //インデックスメソッドを定義
    public function index()
    {
        //表示するデータ
        $user = [
            'name' => '山田太郎',
            'age' => 25,
            'hobbies' => ['プログラミング', '読書', '旅行']
        ];

        //ビューにデータを表示
        return view('profile', $user);
    }

}
