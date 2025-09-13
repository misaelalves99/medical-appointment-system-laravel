<!-- resources/views/patients/delete.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/patients/delete.css'])
@endpush

@section('title', 'Excluir Paciente')

@section('content')
<div class="container">
    <h1>Confirmar Exclusão</h1>
    <p>
        Tem certeza de que deseja excluir o paciente 
        <strong>{{ $patient->name }}</strong>?
    </p>

    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="deleteButton">Excluir</button>
    </form>

    <a href="{{ route('patients.index') }}">
        <button type="button" class="cancelButton">Cancelar</button>
    </a>
</div>
