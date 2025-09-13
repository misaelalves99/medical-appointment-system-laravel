<!-- resources/views/home/home.blade.php -->

@extends('layouts.app')

@section('title', 'Página Inicial')

@push('styles')
    @vite(['resources/css/home/home.css'])
@endpush

@section('content')
<div class="homeContainer">
    <h1>Bem-vindo ao Sistema de Agendamento Médico</h1>
    <p class="homeSubtitle">Escolha uma das opções abaixo:</p>

    <div class="homeButtons">
        <a href="{{ route('patients.index') }}" class="homeBtn patientBtn">Gerenciar Pacientes</a>
        <a href="{{ route('doctors.index') }}" class="homeBtn doctorBtn">Gerenciar Médicos</a>
        <a href="{{ route('specialties.index') }}" class="homeBtn specialtyBtn">Gerenciar Especialidades</a>
        <a href="{{ route('appointments.index') }}" class="homeBtn appointmentBtn">Gerenciar Consultas</a>
    </div>
</div>
@endsection
