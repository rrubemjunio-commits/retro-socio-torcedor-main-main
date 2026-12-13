<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PagamentoController extends Controller
{
    private const PLANOS = [
        'Bronze' => 19.90,
        'Prata' => 39.90,
        'Ouro' => 69.90,
    ];

    public function show(string $plano): View
    {
        abort_unless(array_key_exists($plano, self::PLANOS), 404);

        return view('pagamento.index', [
            'plano' => $plano,
            'valor' => self::PLANOS[$plano],
        ]);
    }

    public function confirmar(Request $request, string $plano): RedirectResponse
    {
        abort_unless(array_key_exists($plano, self::PLANOS), 404);

        $request->validate([
            'metodo' => ['required', Rule::in(['cartao', 'pix', 'boleto'])],
        ]);

        $usuario = $request->user();
        $inicioAssinatura = now();
        $validadeAssinatura = $inicioAssinatura->copy()->addMonthNoOverflow();

        DB::transaction(function () use ($usuario, $plano, $inicioAssinatura, $validadeAssinatura): void {
            $usuario->update([
                'plano' => $plano,
                'assinatura_iniciada_em' => $inicioAssinatura,
                'assinatura_valida_ate' => $validadeAssinatura,
            ]);

            Socio::updateOrCreate(
                ['cpf' => $usuario->cpf],
                [
                    'nome' => $usuario->name,
                    'cpf' => $usuario->cpf,
                    'telefone' => $usuario->telefone,
                    'email' => $usuario->email,
                    'data_nascimento' => $usuario->data_nascimento,
                    'plano' => $plano,
                ]
            );
        });

        return redirect()->route('home')
            ->with('sucesso', 'Seu plano foi ativado com sucesso! Você agora é sócio VIP.');
    }
}
