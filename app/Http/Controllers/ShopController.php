<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    /**
     * Показать страницу магазина
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $club_id = $user->club_id;
        $user_id = $user->id;

        return view('shop.index', compact('club_id', 'user_id'));
    }
}
