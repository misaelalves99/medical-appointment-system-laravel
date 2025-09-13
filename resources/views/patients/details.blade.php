<!-- resources/views/patients/show.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/patients/details.css'])
@endpush

@section('title', 'Detalhes do Paciente')

@section('content')
<div class="patientDetailsContainer">
    <h1>Detalhes do Paciente</h1>

    @if ($patient->profile_picture_path)
        <img src="{{ asset('storage/' . $patient->profile_picture_path) }}" 
             alt="Foto do Paciente" 
             class="profileImage">
    @endif

    <p><strong>Nome:</strong> {{ $patient->name }}</p>
    <p><strong>CPF:</strong> {{ $patient->cpf ?? '-' }}</p>
    <p><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') }}</p>
    <p><strong>Sexo:</strong> {{ $patient->gender ?? '-' }}</p>
    <p><strong>Telefone:</strong> {{ $patient->phone ?? '-' }}</p>
    <p><strong>Email:</strong> {{ $patient->email ?? '-' }}</p>
    <p><strong>Endereço:</strong> {{ $patient->address ?? '-' }}</p>

    <div class="actions">
        <a href="{{ route('patients.edit', $patient->id) }}">
            <button class="edit">Editar</button>
        </a>
        <a href="{{ route('patients.index') }}">
            <button class="back">Voltar para a Lista</button>
        </a>
    </div>
</div>
