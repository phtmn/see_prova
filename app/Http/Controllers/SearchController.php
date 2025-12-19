<?php

namespace App\Http\Controllers;

use App\Models\{Home, User, Profile, Good, CollectionPoint, Offer};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $category = $request->input('category'); // valor padrão = goods
        $user = Auth::user();

        $goods = $users = $collectionPoints = $offers = collect(); // inicializa vazio

        switch ($category) {
            case 'goods':
                $goods = Good::orderBy('updated_at', 'desc')->paginate(10);
                break;

            case 'users':
                $users = User::paginate(10);
                break;

            case 'collectionPoints':
                $collectionPoints = CollectionPoint::paginate(10);
                break;

            case 'offers':
                $offers = Offer::paginate(10);
                break;
        }

        return view('search.index', compact(
            'goods',
            'users',
            'collectionPoints',
            'offers',
            'category'
        ));
    }
}
