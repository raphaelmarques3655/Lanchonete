<div class="mt-5">
    <div class="card">

        <h5 class="card-header">Editar Clientes</h5>

        <div class="card-body">

            <form wire:submit.prevent="update">

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control">
                    wire:model="nome"
                </div>

                <div class="mb-3">
                    <label class="form-label">Endereço</label>
                    <input type="text" class="form-control">
                    wire:model="endereco"
                </div>

                <div class="mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control">
                    wire:model="telefone"
                </div>

                <div class="mb-3">
                    <label class="form-label">cpf</label>
                    <input type="text" class="form-control">
                    wire:model="cpf"
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control">
                    wire:model="email"
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="text" class="form-control">
                    wire:model="senha"
                </div>

                <div class="mb-3">
                    <button class="btn btn-primary">
                        Atualizar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

