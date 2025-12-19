<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Good;
use App\Models\User;
use App\Models\GoodDiscard;
use Illuminate\Http\Request;
use App\Models\Award;
use App\Services\TrokinService;
use GMP;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class GoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $goods = Good::where('user_id', Auth::user()->id)->get();

        return view('goods.index', compact('goods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('goods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
     

    public function store(Request $request)
    {
        // 1. Obtém o usuário autenticado
        $user = Auth::user();

        // 2. Define o limite para o usuário comum
        $USER_LIMIT = 3;

        // 3. Aplica a verificação de limite SOMENTE se o usuário for 'user'
        if ($user->type === 'user') {
            // Conta quantos cadastros (Goods) o usuário já possui
            $goodsCount = Good::where('user_id', $user->id)->count();

            if ($goodsCount >= $USER_LIMIT) {
                // Limite atingido, redireciona com erro
                return redirect()->route('goods.index')->with('error', 'Você atingiu o limite máximo de ' . $USER_LIMIT . ' cadastros permitidos para seu tipo de conta.');
            }
        }

        // Se o usuário for 'userpro', ou se o 'user' não atingiu o limite, o código continua.

        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('Goods');
            $data['image'] = $path;
        }

        // Preparação dos dados
        $data['is_visible']   = $request->has('is_visible') ? true : false;
        $data['goal']         = $request->input('goal') ?? null;
        $data['availability'] = $request->input('availability') ?? null;
        $data['user_id']      = $user->id;

        Good::create($data);

        return redirect()->route('goods.index')->with('success', 'Cadastrado com Sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($Id)
    {
        $good = Good::where('user_id', Auth::user()->id)
            ->where('id', $Id)
            ->firstOrFail();

        return view('goods.edit', compact('good'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Good $good)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($good->image) {
                Storage::delete($good->image);
            }
            $path = $request->file('image')->store('Goods');
            $data['image'] = $path;
        }


        $data['is_visible'] = $request->has('is_visible') ? true : false;
        $good->update($data);

        return redirect()->route('goods.index')->with('success', 'Atualizado com Sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Request $request, Good $good)
    {
        // 1. Validar se o 'discard_reason' foi enviado pelo modal
        // O campo 'discard_reason' foi adicionado no modal no passo anterior
     
        $request->validate([
            'discard_reason' => 'required|string|max:100',
        ]);

        try {
            // Usar uma transação para garantir que, se um passo falhar, tudo é revertido.
            DB::beginTransaction();

            // 2. Registrar o histórico de descarte         
            GoodDiscard::create([
                'good_id' => $good->id, // VERIFIQUE: Esta variável é a correta
                'user_id' => Auth::id(),
                'reason'  => $request->input('discard_reason'),
                'discarded_at' => now(),
            ]);
 
            // 3. Excluir o Bem
            $good->delete();

            DB::commit();

            // 4. Redirecionar com mensagem de sucesso
            return redirect()->route('goods.index')->with('success', 'Removido com Sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            // Lógica de erro, log, e redirecionamento
            return redirect()->route('goods.index')->with('error', 'Erro ao processar o descarte: ' . $e->getMessage());
        }
    }
}
