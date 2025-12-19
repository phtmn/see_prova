<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Termwind\Components\Ol;

class AdminOfferController extends Controller
{
    public function index()
    {
        $offers = Offer::where('user_id', Auth::user()->id)->get();

        return view('admin.offer.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offer.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('Offer');
            $data['image'] = $path;
        }

        $user = Auth::user();

        $data['user_id'] = $user->id;

        Offer::create($data);

        return redirect()->route('offer.index')
            ->with('success', 'Cadastrado com Sucesso!');
    }


    public function edit($id)
    {
        // Buscar a oferta do usuário autenticado
        $offer = Offer::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        return view('admin.offer.edit', compact('offer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $offer = Offer::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($offer->image) {
                Storage::delete($offer->image);
            }
            $path = $request->file('image')->store('Offer');
            $data['image'] = $path;
        }

        $data['is_visible'] = $request->has('is_visible') ? true : false;

        $offer->update($data);

        return redirect()->route('offer.index')
            ->with('success', 'Atualizado com Sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offer $offer)
    {

        $offer->delete();

        return redirect()->route('offer.index')->with('success', 'Removido com Sucesso!');
    }
}
