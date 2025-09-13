<!-- resources/views/patients/upload_profile_picture.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/patients/upload_profile_picture.css'])
@endpush

@section('title', 'Upload de Foto de Perfil')

@section('content')
<div class="uploadProfileContainer">
    @if (!$patient)
        <h1>Upload de Foto de Perfil</h1>
        <p>Paciente não encontrado.</p>
        <a href="{{ route('patients.index') }}">
            <button class="back">Voltar</button>
        </a>
    @else
        <h1>Upload de Foto de Perfil</h1>

        <p>
            <strong>Nome:</strong> {{ $patient->name }}
        </p>

        <form action="{{ route('patients.uploadProfilePicture', $patient->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $patient->id }}">

            <div>
                <label for="profilePicture">Selecionar Foto:</label>
                <input
                    type="file"
                    id="profilePicture"
                    name="profilePicture"
                    accept="image/*"
                    required
                >
            </div>

            <button type="submit">Enviar Foto</button>
        </form>

        <a href="{{ route('patients.index') }}">
            <button class="back">Voltar</button>
        </a>
    @endif
</div>
