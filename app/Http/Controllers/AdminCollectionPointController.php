<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CollectionPoint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminCollectionPointController extends Controller
{
    public function index()
    {
        $collectors = CollectionPoint::where('user_id', Auth::user()->id)->get();

        return view('admin.collection_points.index', compact('collectors'));
    }

    public function create()
    {
        return view('admin.collection_points.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('CollectionPoint');
            $data['image'] = $path;
        }

        $user = Auth::user();

        $data['is_visible'] = $request->boolean('is_visible');
        $data['home_pickup']  = $request->input('home_pickup', 0);

        $data['user_id'] = $user->id;

        CollectionPoint::create($data);

        return redirect()->route('collectionPoints.index')
            ->with('success', 'Cadastrado com Sucesso!');
    }


    public function edit($Id)
    {
        // Encontrar o serviço específico pelo ID
        $collectors = CollectionPoint::where('user_id', Auth::user()->id)
            ->where('id', $Id)
            ->firstOrFail();

        return view('admin.collection_points.edit', compact('collectors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $collectionPoint = CollectionPoint::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($collectionPoint->image) {
                Storage::delete($collectionPoint->image);
            }
            $path = $request->file('image')->store('CollectionPoint');
            $data['image'] = $path;
        }

        $data['is_visible'] = $request->has('is_visible');
        $data['home_pickup'] = $request->boolean('home_pickup');
        $collectionPoint->update($data);

        return redirect()->route('collectionPoints.index')
            ->with('success', 'Atualizado com sucesso!');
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

        return view('admin.collection_points.search', compact('collectors', 'users'));
    }
}
