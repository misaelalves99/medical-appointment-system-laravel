<!-- resources/views/patients/index.blade.php -->

@extends('layouts.app')

@section('title', 'Pacientes')

@push('styles')
    @vite(['resources/css/patients/index.css'])
@endpush

@section('content')
<div class="container">
    <h1>Pacientes</h1>

    <div class="actionsContainer">
        <a href="{{ route('patients.create') }}">
            <button class="createButton">Cadastrar Novo Paciente</button>
        </a>

        <form method="GET" action="{{ route('patients.index') }}">
            <input
                type="text"
                name="search"
                placeholder="Pesquisar por ID, Nome, CPF ou Telefone..."
                value="{{ request('search') }}"
                class="searchInput"
                oninput="this.form.submit()"
            >
        </form>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->cpf }}</td>
                <td>{{ $patient->phone ?? '-' }}</td>
                <td class="actionsColumn">
                    <a href="{{ route('patients.show', $patient->id) }}">
                        <button class="detailsButton">Detalhes</button>
                    </a>
                    <a href="{{ route('patients.edit', $patient->id) }}">
                        <button class="editButton">Editar</button>
                    </a>
                    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="deleteButton" onclick="return confirm('Deseja realmente excluir este paciente?')">Excluir</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Nenhum paciente encontrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
