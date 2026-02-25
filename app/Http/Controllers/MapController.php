<?php

namespace App\Http\Controllers;

use App\Models\Map;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    /**
     * Показать страницу карты
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $club_id = $user->club_id;
        $comps = Map::where('club_id', $club_id)->orderBy('id_comp')->get();

        return view('map.index', compact('club_id', 'comps'));
    }
}
