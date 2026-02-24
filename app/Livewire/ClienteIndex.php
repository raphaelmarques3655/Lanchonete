<?php

namespace App\Livewire;

use Livewire\Component;

class ClienteIndex extends Component
{
    public function render()
    {
        return view('livewire.cliente-index', [
            'clientes' => \App\Models\Cliente::all()
        ]);
    }

    public function delete($id)
    {
        \App\Models\Cliente::find($id)->delete();

        session()->flash('sucess', 'Cliente excluido');
    }
}
