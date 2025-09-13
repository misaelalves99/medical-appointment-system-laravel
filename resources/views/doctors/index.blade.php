<?php
// resources/views/doctors/index.blade.php
?>

@extends('layouts.app')

@section('title', 'Lista de Médicos')

@push('styles')
    @vite([
        'resources/css/app.css',
        'resources/css/doctors/index.css'
    ])
@endpush

@section('content')
<div class="doctorIndexContainer">
    <h1>Lista de Médicos</h1>

    <div class="actionsContainer">
        <a href="{{ route('doctors.create') }}">
            <button class="createButton">Cadastrar Novo Médico</button>
        </a>

        <form method="GET" action="{{ route('doctors.index') }}">
            <input
                type="text"
                name="search"
                placeholder="Pesquisar por ID, Nome, CRM, Especialidade ou Status..."
                value="{{ request('search') }}"
                class="searchInput"
                oninput="this.form.submit()"
            >
        </form>
    </div>

    @if($doctors->isEmpty())
        <p class="noResults">Nenhum médico encontrado.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CRM</th>
                    <th>Especialidade</th>
                    <th>Ativo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctors as $doctor)
                    @php
                        $isActive = $doctor->isActive ? 'Sim' : 'Não';
                    @endphp
                    <tr>
                        <td>{{ $doctor->id }}</td>
                        <td>{{ $doctor->name }}</td>
                        <td>{{ $doctor->crm }}</td>
                        <td>{{ $doctor->specialty }}</td>
                        <td>{{ $isActive }}</td>
                        <td class="actionsColumn">
                            <a href="{{ route('doctors.show', $doctor->id) }}">
                                <button class="detailsButton">Detalhes</button>
                            </a>
                            <a href="{{ route('doctors.edit', $doctor->id) }}">
                                <button class="editButton">Editar</button>
                            </a>
                            <form method="POST" action="{{ route('doctors.destroy', $doctor->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="deleteButton" onclick="return confirm('Deseja realmente excluir este médico?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
