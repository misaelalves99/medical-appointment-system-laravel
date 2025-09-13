<?php
// resources/views/doctors/create.blade.php
?>

@extends('layouts.app')

@section('title', 'Cadastrar Médico')

@push('styles')
    @vite(['resources/css/doctors/create.css'])
@endpush

@section('content')
<div class="container">
    <h1>Cadastrar Médico</h1>

    <form method="POST" action="{{ route('doctors.store') }}">
        @csrf

        <div>
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="crm">CRM</label>
            <input id="crm" name="crm" type="text" value="{{ old('crm') }}" required>
        </div>

        <div>
            <label for="specialty">Especialidade</label>
            <select id="specialty" name="specialty" required>
                <option value="">Selecione uma especialidade</option>
                @foreach($specialties as $s)
                    <option value="{{ $s->name }}" @selected(old('specialty') == $s->name)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="phone">Telefone</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required>
        </div>

        <label class="checkboxLabel">
            <input type="checkbox" name="isActive" value="1" @checked(old('isActive'))>
            Ativo
        </label>

        <button type="submit">Salvar</button>
        <a href="{{ route('doctors.index') }}">
            <button type="button">Cancelar</button>
        </a>
    </form>
</div>
@endsection
