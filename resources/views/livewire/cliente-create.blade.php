<div class="mt-5">
    <div class="card">
        <h5 class="card-header"> Cadastro de Tarefas</h5>
        <div class="card-body">
            <form wire:submit.prevent="store">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" wire:model="nome" name="nome" id="nome"
                        placeholder="Ex: Bruno">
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
                    <input type="password" class="form-control">
                    wire:model="senha"
                </div>

                <div class="mb-3">
                    <button class="btn btn-success">
                        Salvar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
