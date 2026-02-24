<?php

namespace App\Livewire;

use Livewire\Component;

class ClienteCreate extends Component
{
    public $nome;
    public $cpf;
    public $email;
    public $senha;
    public $telefone;
    public $endereco;


    public function store()
    {
        ClienteCreate::create([
            'nome' => $this->nome,
            'cpf' => $this->cpf,
            'email' => $this->email,
            'senha' => $this->senha,
            'telefone' => $this->telefone,
            'endereco' => $this->endereco
        ]);

        session()->flash('success', 'Cliente cadastrado com sucesso');

        $this->reset();
    }
    public function render()
    {

        return view('livewire.cliente-create');
    }
}
