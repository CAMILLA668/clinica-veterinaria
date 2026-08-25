@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2>Editar Serviço: {{ $servico->name }}</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('servicos.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $servico->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Descrição</label>
                    <input type="text" name="text" class="form-control value="{{ old('descricao', $servico->descricao)}}"><div class="invalid-feedback">{{ $message }}</div>@error('descricao') @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Preço</label>
                    <input type="preco" name="preco" class="form-control @error('preco') is-invalid @enderror">
                     <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>


                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="1" {{ old('status', $user->status) == '1' ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ old('status', $user->status) == '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Atualizar Serviço</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
