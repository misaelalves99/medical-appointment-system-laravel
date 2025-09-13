<?php
// resources/views/doctors/details.blade.php
?>

@extends('layouts.app')

@section('title', 'Detalhes do Médico')

@push('styles')
    @vite(['resources/css/doctors/details.css'])
@endpush

@section('content')
<div class="container">
    <h1>Detalhes do Médico</h1>

    <p><strong>Nome:</strong> {{ $doctor->name }}</p>
    <p><strong>CRM:</strong> {{ $doctor->crm }}</p>
    <p><strong>Especialidade:</strong> {{ $doctor->specialty }}</p>
    <p><strong>Email:</strong> {{ $doctor->email }}</p>
    <p><strong>Telefone:</strong> {{ $doctor->phone }}</p>
    <p><strong>Ativo:</strong> {{ $doctor->isActive ? 'Sim' : 'Não' }}</p>

    <div class="actions">
        <a href="{{ route('doctors.edit', $doctor->id) }}">
            <button class="edit">Editar</button>
        </a>
        <a href="{{ route('doctors.index') }}">
            <button class="back">Voltar</button>
        </a>
    </div>
</div>
@endsection
