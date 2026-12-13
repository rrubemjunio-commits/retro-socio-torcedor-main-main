<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\ReservaIngresso;
use App\Models\Socio;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocioController extends Controller
{
    public function minhaConta(Request $request)
    {
        $usuario = $request->user()->load('reservasIngressos');

        return view('socios.minha-conta', compact('usuario'));
    }

    public function create()
    {
        return view('socios.create');
    }

    public function form()
    {
        return view('socios.form');
    }

    public function store(Request $request)
    {
        $cpf = $request->input('cpf');

        if (is_string($cpf) && preg_match('/^(?:[0-9]{11}|[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2})$/', $cpf)) {
            $request->merge(['cpf' => str_replace(['.', '-'], '', $cpf)]);
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => [
                'bail',
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (! $this->cpfValido($value)) {
                        $fail('Informe um CPF válido.');
                    }
                },
                'unique:users,cpf',
            ],
            'telefone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'data_nascimento' => ['required', 'date_format:d/m/Y'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nome.required' => 'Informe o nome completo.',
            'cpf.required' => 'Informe o CPF.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.required' => 'Informe o telefone.',
            'data_nascimento.required' => 'Informe a data de nascimento.',
            'data_nascimento.date_format' => 'Informe a data no formato dd/mm/aaaa.',
            'password.required' => 'Informe uma senha.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
        ]);

        $usuario = User::create([
            'name' => $dados['nome'],
            'email' => $dados['email'],
            'password' => $dados['password'],
            'cpf' => $dados['cpf'],
            'telefone' => $dados['telefone'],
            'data_nascimento' => Carbon::createFromFormat('!d/m/Y', $dados['data_nascimento'])->toDateString(),
            'plano' => null,
            'ativo' => true,
            'papel' => 'socio',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('sucesso', 'Conta criada! Escolha um plano e aprove a assinatura para se tornar sócio.');
    }

    private function cpfValido(mixed $value): bool
    {
        if (! is_string($value) || ! preg_match('/^[0-9]{11}$/', $value) || preg_match('/^([0-9])\1{10}$/', $value)) {
            return false;
        }

        foreach ([9, 10] as $length) {
            $sum = 0;

            for ($index = 0; $index < $length; $index++) {
                $sum += (int) $value[$index] * ($length + 1 - $index);
            }

            $remainder = $sum % 11;
            $digit = $remainder < 2 ? 0 : 11 - $remainder;

            if ((int) $value[$length] !== $digit) {
                return false;
            }
        }

        return true;
    }

    public function index()
    {
        $socios = Socio::whereNotNull('plano')->latest()->get();
        $sociosVaziosVisibilidade = $socios->isEmpty() ? '' : 'd-none';
        $usuarios = User::latest()->get();
        $usuariosVaziosVisibilidade = $usuarios->isEmpty() ? '' : 'd-none';
        $categorias = Categoria::withCount('produtos')->orderBy('nome')->get();
        $ingressos = ReservaIngresso::with('user')->latest()->get();

        $metricas = [
            'usuarios' => $usuarios->count(),
            'socios' => $socios->count(),
            'bronze' => $socios->where('plano', 'Bronze')->count(),
            'prata' => $socios->where('plano', 'Prata')->count(),
            'ouro' => $socios->where('plano', 'Ouro')->count(),
            'categorias' => $categorias->count(),
            'ingressos' => $ingressos->sum('quantidade'),
        ];

        return view('socios.index', compact(
            'socios',
            'sociosVaziosVisibilidade',
            'usuarios',
            'usuariosVaziosVisibilidade',
            'ingressos',
            'categorias',
            'metricas'
        ));
    }
}
