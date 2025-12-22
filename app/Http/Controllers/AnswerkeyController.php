<?php

namespace App\Http\Controllers;

use App\Models\Answerkey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Google\Gemini\Laravel\Facades\Gemini;


class AnswerkeyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtém gabaritos do usuário logado
        $answerkeys = Answerkey::where('user_id', Auth::id())->latest()->get();
        return view('answerkey.index', compact('answerkeys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('answerkey.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        //dd($request->all());
        // 1. Validação dos dados
        $request->validate([
            'subject'        => 'required|string|max:255',
            'question_count' => 'required|integer|min:1|max:25',
            'answer_type'    => 'required|in:boolean,abcd,abcde',
            'answers'        => 'required|array', // Recebe os inputs dinâmicos do JS
            'attachment'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        try {
            // 2. Criar a instância do Gabarito
            $answerkey = new Answerkey();

            // 3. Preencher dados automáticos e do usuário
            $answerkey->user_id = Auth::id();

            // Gera um código único de 8 caracteres (Ex: GK82S1PW)
            $answerkey->code = Str::upper(Str::random(8));

            $answerkey->subject = $request->subject;
            $answerkey->question_count = $request->question_count;
            $answerkey->answer_type = $request->answer_type;

            // O Laravel converterá o array de respostas em JSON automaticamente 
            // graças ao $casts no Model que configuramos anteriormente
            $answerkey->responses = $request->answers;


            // 4. Tratar o upload do anexo
            if ($request->hasFile('attachment')) {
                // Salva na pasta 'storage/app/public/gabaritos'
                $path = $request->file('attachment')->store('gabaritos', 'public');
                $answerkey->attachment = $path;
            }

            // 5. Salvar no banco
            $answerkey->save();

            ProcessPdfWithGemini::dispatch($answerkey);

            // 6. Redirecionar com mensagem de sucesso
            return redirect()
                ->route('answerkey.index')
                ->with('success', 'Gabarito "' . $answerkey->code . '" criado com sucesso e pronto para correção com IA!');
        } catch (\Exception $e) {
            // Em caso de erro, volta para o formulário com o erro detalhado
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erro ao salvar gabarito: ' . $e->getMessage());
        }
    }

     
    /**
     * Display the specified resource.
     */
    public function show(Answerkey $answerkey)
    {
        // Verifica se o gabarito pertence ao usuário logado por segurança
        if ($answerkey->user_id !== Auth::id()) {
            abort(403);
        }

        return view('answerkey.show', compact('answerkey'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Answerkey $answerkey)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Answerkey $answerkey)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Answerkey $answerkey)
    {
        //
    }
}
