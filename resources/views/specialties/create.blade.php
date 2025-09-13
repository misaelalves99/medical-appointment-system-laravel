<!-- resources/views/specialties/create.blade.php -->

@extends('layouts.app')

@section('title', 'Cadastrar Nova Especialidade')

@push('styles')
    @vite([
        'resources/css/app.css',
        'resources/css/specialties/create.css'
    ])
@endpush

@section('content')
<div class="createSpecialtyContainer">
    <h1>Cadastrar Nova Especialidade</h1>

    <form action="{{ route('specialties.store') }}" method="POST">
        @csrf

        <div>
            <label for="specialtyName">Nome da Especialidade:</label>
            <input 
                type="text" 
                id="specialtyName" 
                name="name" 
                value="{{ old('name') }}" 
                required
            />
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="formButtons">
            <button type="submit">Salvar</button>
            <a href="{{ route('specialties.index') }}" class="backButton">Voltar</a>
        </div>
    </form>
</div>
@endsection
