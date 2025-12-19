<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminMaterialController extends Controller
{
    public function create()
    {
        $materials = Material::all();
        return view('collectionPoints.create', compact('materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:materials,name',
        ]);

        $material = Material::create(['name' => ucfirst(trim($request->name))]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'material' => $material]);
        }

        return redirect()->back()->with('success', 'Material adicionado com sucesso!');
    }
}
