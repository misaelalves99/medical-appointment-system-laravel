<!-- resources/views/patients/edit.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/patients/edit.css'])
@endpush

@section('title', 'Editar Paciente')

@section('content')
<div class="editPatientContainer">
    <h1>Editar Paciente</h1>

    @if (!$patient)
        <p>Paciente não encontrado.</p>
        <a href="{{ route('patients.index') }}">
            <button class="back">Voltar</button>
        </a>
    @else
        <form action="{{ route('patients.update', $patient->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" value="{{ $patient->id }}">

            <div>
                <label for="name">Nome:</label>
                <input id="name" name="name" type="text" value="{{ old('name', $patient->name) }}" required>
            </div>

            <div>
                <label for="cpf">CPF:</label>
                <input id="cpf" name="cpf" type="text" value="{{ old('cpf', $patient->cpf) }}" required>
            </div>

            <div>
                <label for="date_of_birth">Data de Nascimento:</label>
                <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $patient->date_of_birth) }}" required>
            </div>

            <div>
                <label for="gender">Sexo:</label>
                <select id="gender" name="gender" required>
                    <option value="">Selecione</option>
                    <option value="Masculino" {{ old('gender', $patient->gender) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Feminino" {{ old('gender', $patient->gender) == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                    <option value="Outro" {{ old('gender', $patient->gender) == 'Outro' ? 'selected' : '' }}>Outro</option>
                </select>
            </div>

            <div>
                <label for="phone">Telefone:</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone', $patient->phone) }}">
            </div>

            <div>
                <label for="email">Email:</label>
                <input id="email" name="email" type="email" value="{{ old('email', $patient->email) }}">
            </div>

            <div>
                <label for="address">Endereço:</label>
                <input id="address" name="address" type="text" value="{{ old('address', $patient->address) }}">
            </div>

            <button type="submit">Salvar Alterações</button>
        </form>

        <a href="{{ route('patients.index') }}">
            <button class="back">Voltar</button>
        </a>
    @endif
</div>
