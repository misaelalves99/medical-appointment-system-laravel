<!-- resources/views/appointments/confirm.blade.php -->

@extends('layouts.app')

@section('title', 'Confirmar Consulta')

@push('styles')
    @vite(['resources/css/appointments/confirm.css'])
@endpush

@section('content')
<div class="confirmContainer">
    <h1>Confirmar Consulta</h1>
    <p>Deseja confirmar esta consulta?</p>

    <ul>
        <li><strong>Data e Hora:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->translatedFormat('d/m/Y H:i') }}</li>
        <li><strong>Paciente:</strong> {{ $appointment->patient_name ?? "ID {$appointment->patient_id}" }}</li>
        <li><strong>Médico:</strong> {{ $appointment->doctor_name ?? "ID {$appointment->doctor_id}" }}</li>
    </ul>

    <form action="{{ route('appointments.confirm', $appointment->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btnSuccess">Confirmar</button>
    </form>

    <a href="{{ route('appointments.index') }}" class="backLink">Cancelar</a>
</div>
@endsection
