<!-- resources/views/patients/create.blade.php -->

@extends('layouts.app')

@section('title', 'Cadastrar Paciente')

@push('styles')
    @vite([
        'resources/css/app.css',       {{-- CSS global com navbar e footer --}}
        'resources/css/patients/create.css' {{-- CSS específico para create patient --}}
    ])
@endpush

@section('content')
<div class="createPatientContainer">
    <h1>Cadastrar Paciente</h1>

    <form action="{{ route('patients.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nome:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required>
            @error('cpf')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="dateOfBirth">Data de Nascimento:</label>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="{{ old('dateOfBirth') }}" required>
            @error('dateOfBirth')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="gender">Sexo:</label>
            <select id="gender" name="gender" required>
                <option value="">Selecione</option>
                <option value="Masculino" {{ old('gender') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="Feminino" {{ old('gender') == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                <option value="Outro" {{ old('gender') == 'Outro' ? 'selected' : '' }}>Outro</option>
            </select>
            @error('gender')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="phone">Telefone:</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
            @error('phone')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="address">Endereço:</label>
            <input type="text" id="address" name="address" value="{{ old('address') }}" required>
            @error('address')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="formButtons">
            <button type="submit">Salvar</button>
            <a href="{{ route('patients.index') }}" class="cancelButton">Cancelar</a>
        </div>
    </form>
</div>
@endsection
