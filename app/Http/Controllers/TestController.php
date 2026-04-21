<?php

namespace App\Http\Controllers;

use App\Services\WecomService;

class TestController extends Controller
{
    public function index(WecomService $wecom)
    {
        $res = $wecom->text('重要通知都在这里');

        dd($res);
    }
}
