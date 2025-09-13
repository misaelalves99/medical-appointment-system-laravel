<!-- resources/views/specialties/index.blade.php -->

@extends('layouts.app')

@section('title', 'Lista de Especialidades')

@push('styles')
    @vite([
        'resources/css/app.css',          {{-- CSS global com navbar e footer --}}
        'resources/css/specialties/index.css' {{-- CSS específico para specialties --}}
    ])
@endpush

@section('content')
<div class="specialtyIndexContainer">
    <h1>Especialidades</h1>

    <a href="{{ route('specialties.create') }}" class="createLink">Cadastrar Nova Especialidade</a>

    <form method="GET" class="mb-3">
        <input
            type="text"
            name="filter"
            value="{{ request('filter') }}"
            placeholder="Pesquisar por Nome ou ID..."
            class="searchInput"
            oninput="this.form.submit()"
        />
    </form>

    @if($specialties->isEmpty())
        <p class="noResults">Nenhuma especialidade encontrada.</p>
    @else
        <table class="specialtyTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($specialties as $specialty)
                    @if(
                        empty(request('filter')) ||
                        str_contains(strtolower($specialty->name), strtolower(request('filter'))) ||
                        str_contains((string)$specialty->id, request('filter'))
                    )
                    <tr>
                        <td>{{ $specialty->id }}</td>
                        <td>{{ $specialty->name }}</td>
                        <td class="actionsColumn">
                            <a href="{{ route('specialties.show', $specialty->id) }}" class="detailsLink details">Detalhes</a>
                            <a href="{{ route('specialties.edit', $specialty->id) }}" class="detailsLink edit">Editar</a>
                            <a href="{{ route('specialties.delete', $specialty->id) }}" class="detailsLink delete">Excluir</a>
                        </td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
