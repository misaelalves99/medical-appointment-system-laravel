<!-- resources/views/specialties/edit.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/specialties/edit.css'])
@endpush

@section('title', 'Editar Especialidade')

@section('content')
<div class="editSpecialtyContainer">
    <h1>Editar Especialidade</h1>

    @if($specialty)
        <form action="{{ route('specialties.update', $specialty->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="specialtyName">Nome da Especialidade:</label>
                <input
                    id="specialtyName"
                    name="name"
                    type="text"
                    class="form-control"
                    value="{{ old('name', $specialty->name) }}"
                    required
                />
                @error('name')
                    <span class="textDanger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">Salvar Alterações</button>
        </form>

        <a href="{{ route('specialties.index') }}" class="btn-secondary">Voltar</a>
    @else
        <p>Especialidade não encontrada.</p>
    @endif
</div>
