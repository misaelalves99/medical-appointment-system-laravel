<?php
// resources/views/doctors/delete.blade.php
?>

@extends('layouts.app')

@section('title', 'Excluir Médico')

@push('styles')
    @vite(['resources/css/doctors/delete.css'])
@endpush

@section('content')
<div class="container">
    <h1>Confirmar Exclusão</h1>
    <p>
        Tem certeza de que deseja excluir o doutor 
        <strong>{{ $doctor->name }}</strong>?
    </p>

    <form method="POST" action="{{ route('doctors.destroy', $doctor->id) }}">
        @csrf
        @method('DELETE')

        <button type="submit" class="deleteButton">Excluir</button>
        <a href="{{ route('doctors.index') }}">
            <button type="button" class="cancelButton">Cancelar</button>
        </a>
    </form>
</div>
@endsection
