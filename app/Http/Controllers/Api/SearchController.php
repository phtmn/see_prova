<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Stuff;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $states = config('admin.states');
        $categories = Category::where('is_active', 1)->get();

        $query = Stuff::query();

        if ($request->has('term')) {
            $query->where('title', 'like', '%' . $request->input('term') . '%');
            $query->where('description', 'like', '%' . $request->input('term') . '%');
        }

        if ($request->has('operation')) {
            $query->where('operation', $request->input('operation'));
        }

        if ($request->has('state')) {
            $query->where('uf', $request->input('state'));
        }

        //aplica o filtro da categoria for diferente de 'all'
        if ($request->has('category_id') && $request->category != 'all') {
            $query->where('category_id', $request->input('category'));
        }

        $results = $query->get();

        return response()->json([
            'success' => true,
            'data' => [
                'categories' => $categories,
                'states' => $states,
                'data' => $results
            ],
            'message' => ''
        ]);
    }
}
