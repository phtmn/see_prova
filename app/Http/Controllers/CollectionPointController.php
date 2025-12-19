<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CollectionPoint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CollectionPointController extends Controller
{
    public function index()
    {
        $collectors = CollectionPoint::where('user_id', Auth::user()->id)->get();

        return view('collection_points.index', compact('collectors'));
    }

    public function create()
    {
        return view('collection_points.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'zipcode'       => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'number'        => 'nullable|string|max:20',
            'district'      => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'state'         => 'nullable|string|max:2',
            'whatsapp'      => 'nullable|string|max:20',
            'is_visible'    => 'boolean',
            'home_pickup'   => 'boolean',
            'material_type' => 'array',
        ]);

        // Upload de imagem
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('collection_points', 'public');
        }

        // Usuário logado
        $validated['user_id'] = Auth::id();

        // Default se não vier material_type
        $validated['material_type'] = $request->input('material_type', []);

        CollectionPoint::create($validated);

        return redirect()
            ->route('admin.collectionPoints.index') // 👈 corrigido para o nome do resource
            ->with('success', 'Ponto de coleta cadastrado com sucesso!');
    }


    public function edit($id)
    {
        // Buscar ponto de coleta do usuário autenticado
        $collectionPoint = CollectionPoint::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        return view('collection_points.edit', compact('collectionPoint'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CollectionPoint $collectionPoint)
    {
        // Garante que só o dono pode editar
        if ($collectionPoint->user_id !== Auth::id()) {
            abort(403, 'Acesso negado.');
        }

        // Validação igual ao store()
        $validated = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'zipcode'       => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'number'        => 'nullable|string|max:20',
            'district'      => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'state'         => 'nullable|string|max:2',
            'whatsapp'      => 'nullable|string|max:20',
            'is_visible'    => 'boolean',
            'home_pickup'   => 'boolean',
            'material_type' => 'array',
        ]);

        // Upload da nova imagem
        if ($request->hasFile('image')) {
            if ($collectionPoint->image) {
                Storage::disk('public')->delete($collectionPoint->image);
            }
            $validated['image'] = $request->file('image')->store('collection_points', 'public');
        }

        // Garantir campos booleanos
        $validated['is_visible']  = $request->boolean('is_visible');
        $validated['home_pickup'] = $request->boolean('home_pickup');

        // Material type (caso não venha nada)
        $validated['material_type'] = $request->input('material_type', []);

        $collectionPoint->update($validated);

        return redirect()
            ->route('admin.collectionPoints.index') // 👈 mesmo route usado no store
            ->with('success', 'Ponto de coleta atualizado com sucesso!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CollectionPoint $collectionPoint)
    {

        $collectionPoint->delete();

        return redirect()->route('collectionPoints.index')->with('success', 'Removido com Sucesso!');
    }

    public function search()
    {
        $user = Auth::user();
        $collectors = CollectionPoint::orderBy('updated_at', 'desc')->paginate(3);
        $users = User::all();

        return view('collection_points.search', compact('collectors', 'users'));
    }
}
