<div class="mt-5">
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            Lista de Clientes
        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Ações</th>

                    </tr>
                    
                </thead>

                <tbody>

                    @foreach ($clientes as $c)
                        
                    <tr>

                        <td>{{ $c->id }}</td>

                        <td>{{ $c->nome }}</td>

                        <td>{{ $c->email }}</td>

                        <td>{{ $c->telefone }}</td>

                        <td>

                            <a href="{{ route('cliente.editar', ['id'=> $c->id]) }}"
                                class="btn btn-primary btn-sm">
                                Editar
                            </a>

                            <button
                                wire:click="delete ({{ $c->id}})"
                                class="btn btn-danger btn-sm">
                                Excluir
                             </button>

                        </td>

                    </tr>

                    @endforeach

                </tbody>


            </table>
            
        </div>

    </div>
    
</div>
