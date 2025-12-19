<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Good;
use App\Models\CollectionPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{

    public function createGoods(Good $good, $view)
    {
        $user = Auth::user();
        $messages = Chat::where('good_id', $good->id)->get();

        return view('goods.chat', compact('good', 'messages','view'));       
    }

    public function createCollectionPoints(CollectionPoint $collectionPoint, $view)
    {
        $user = Auth::user();
        //$messages = Chat::where('collection_point_id', $collectionPoint->id)->get();
        
        $collectors = CollectionPoint::where('user_id', Auth::user()->id)->get();

        return view('collection_points.chat', compact('collectionPoint', 'collectors', 'view'));       
    }

    public function storeGoods(Request $request, $view)
    {
        $request->validate([
            'message' => 'required|string|max:200',
            'good_id' => 'required'
        ]);

        Chat::create([
            'good_id' => $request->good_id,
            'user_id' => Auth::user()->id,
            'recipient_id' => $request->recipient_id,
            'message' => $request->message
        ]);

        if ($view === 'index') {
            return redirect()->route('goods.chat.index', ['good' => $request->good_id]);
        } elseif ($view === 'search') {
            return redirect()->route('goods.chat.search', ['good' => $request->good_id]);
        } else {
            abort(404); // Retorna uma página 404 se o parâmetro $view for inválido
        }
    }

    public function storeCollectionPoints(Request $request, $view)
    {
        $request->validate([
            'message' => 'required|string|max:200',
            'collection_point_id' => 'required'
        ]);

        Chat::create([
            'collection_point_id' => $request->collection_point_id,
            'user_id' => Auth::user()->id,
            'recipient_id' => $request->recipient_id,
            'message' => $request->message
        ]);

        if ($view === 'index') {
            return redirect()->route('collectionPoints.chat.index', ['collectionPoints' => $request->collection_point_id]);
        } elseif ($view === 'search') {
            return redirect()->route('collectionPoints.chat.search', ['collectionPoints' => $request->collection_point_id]);
        } else {
            abort(404); // Retorna uma página 404 se o parâmetro $view for inválido
        }
    }


   
}
