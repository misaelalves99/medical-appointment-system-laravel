<!-- resources/views/specialties/delete.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/specialties/delete.css'])
@endpush

@section('title', 'Confirmar Exclusão de Especialidade')

@section('content')
<div class="container">
    <h1>Confirmar Exclusão</h1>

    @if($specialty)
        <p>
            Tem certeza de que deseja excluir a especialidade 
            <strong>{{ $specialty->name }}</strong>?
        </p>

        <form action="{{ route('specialties.destroy', $specialty->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="deleteButton">Excluir</button>
        </form>

        <a href="{{ route('specialties.index') }}" class="cancelButton">Cancelar</a>
    @else
        <p>Carregando...</p>
    @endif
</div>
