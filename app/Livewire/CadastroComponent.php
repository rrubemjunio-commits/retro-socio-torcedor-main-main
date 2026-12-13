<?php

namespace App\Livewire;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CadastroComponent extends Component
{
    public ?string $nome = null;

    public ?string $cpf = null;

    public ?string $telefone = null;

    public ?string $email = null;

    public ?string $data_nascimento = null;

    public ?string $password = null;

    public ?string $password_confirmation = null;

    public function cadastrar()
    {
        $cpf = $this->cpf;

        if (is_string($cpf) && preg_match('/^(?:[0-9]{11}|[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2})$/', $cpf)) {
            $this->cpf = str_replace(['.', '-'], '', $cpf);
        }

        $dados = $this->validate([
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

        $user = User::create([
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

        Auth::login($user);
        session()->regenerate();
        session()->flash('sucesso', 'Conta criada! Escolha um plano e aprove a assinatura para se tornar sócio.');

        return $this->redirectRoute('home');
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

    public function render()
    {
        return view('livewire.cadastro-component');
    }
}
