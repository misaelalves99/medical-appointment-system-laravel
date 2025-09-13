<?php
// resources/views/doctors/edit.blade.php
?>

@extends('layouts.app')

@section('title', 'Editar Médico')

@push('styles')
    @vite(['resources/css/doctors/edit.css'])
@endpush

@section('content')
<div class="container">
    <h1>Editar Médico</h1>
    <form method="POST" action="{{ route('doctors.update', $doctor->id) }}">
        @csrf
        @method('PUT')

        <label>
            Nome:
            <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required>
        </label>

        <label>
            CRM:
            <input type="text" name="crm" value="{{ old('crm', $doctor->crm) }}" required>
        </label>

        <label>
            Especialidade:
            <select name="specialty" required>
                <option value="">Selecione uma especialidade</option>
                @foreach($specialties as $s)
                    <option value="{{ $s->name }}" {{ $doctor->specialty === $s->name ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Email:
            <input type="email" name="email" value="{{ old('email', $doctor->email) }}" required>
        </label>

        <label>
            Telefone:
            <input type="tel" name="phone" value="{{ old('phone', $doctor->phone) }}" required>
        </label>

        <label class="checkboxLabel">
            <input type="checkbox" name="isActive" value="1" {{ $doctor->isActive ? 'checked' : '' }}>
            Ativo
        </label>

        <button type="submit">Salvar Alterações</button>
        <a href="{{ route('doctors.index') }}">
            <button type="button">Cancelar</button>
        </a>
    </form>
</div>
