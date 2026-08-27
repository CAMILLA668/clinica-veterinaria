@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="h3 my-4 text-gray-800">Cadastrar Novo Atestado</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            {{-- ATENÇÃO: enctype="multipart/form-data" é obrigatório para upload de arquivos --}}
            <form action="{{ route('certificates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="animal_id" class="form-label">Paciente (Pet) <span class="text-danger">*</span></label>
                        <select name="animal_id" id="animal_id" class="form-select @error('animal_id') is-invalid @enderror" required>
                            <option value="">-- Selecione o Paciente --</option>
                            @foreach($animals as $animal)
                                <option value="{{ $animal->id }}" {{ old('animal_id') == $animal->id ? 'selected' : '' }}>
                                    {{ $animal->name }} (Tutor: {{ $animal->tutor->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('animal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="consultation_id" class="form-label">Consulta Vinculada (Opcional)</label>
                        <select name="consultation_id" id="consultation_id" class="form-select @error('consultation_id') is-invalid @enderror">
                            <option value="">-- Nenhuma / Atestado Avulso --</option>
                            @foreach($consultations as $consultation)
                                <option value="{{ $consultation->id }}" {{ old('consultation_id') == $consultation->id ? 'selected' : '' }}>
                                    Consulta #{{ $consultation->id }} - {{ $consultation->animal->name }} ({{ $consultation->date_time->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('consultation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="title" class="form-label">Título do atestado <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="issue_date" class="form-label">Data de Realização <span class="text-danger">*</span></label>
                        <input type="date" name="issue_date" id="issue_date" class="form-control @error('issue_date') is-invalid @enderror" value="{{ old('issue_date', date('Y-m-d')) }}" required>
                        @error('issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label for="veterinarian" class="form-label">Veterinario</label>
                        <input type="text" name="veterinarian" id="veterinarian" class="form-control @error('veterinarian') is-invalid @enderror" value="{{ old('veterinarian') }}" placeholder="Ex: Dr. Carlos">
                        @error('veterinarian')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                        <label for="file" class="form-label">Arquivo Anexo (Laudo / Imagem) <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.png,.jpg,.jpeg" required>
                        <small class="text-muted">Formatos permitidos: PDF, JPG, PNG. Tamanho máximo: 5 MB.</small>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                        <label for="notes" class="form-label">Observações Médicas</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Descrição do atestado...">{{ old('notes') }}</textarea>
                        @error('observations')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('certificates.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar Exame</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
