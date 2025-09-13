<!-- resources/views/specialties/details.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/specialties/details.css'])
@endpush

@section('title', 'Detalhes da Especialidade')

@section('content')
<div class="specialtyDetailsContainer">
    <h1>Detalhes da Especialidade</h1>

    @if($specialty)
        <p>
            <strong>ID:</strong> {{ $specialty->id }}
        </p>
        <p>
            <strong>Nome:</strong> {{ $specialty->name }}
        </p>

        <div class="actions">
            <a href="{{ route('specialties.edit', $specialty->id) }}" class="edit">Editar</a>
            <a href="{{ route('specialties.index') }}" class="back">Voltar para a Lista</a>
        </div>
    @else
        <p>Especialidade não encontrada.</p>
    @endif
</div>
