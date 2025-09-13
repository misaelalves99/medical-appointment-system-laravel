<!-- resources/views/appointments/cancel.blade.php -->

@extends('layouts.app')

@section('title', 'Cancelar Consulta')

@push('styles')
    @vite(['resources/css/appointments/cancel.css'])
@endpush

@section('content')
<div class="cancelContainer">
    <h1>Cancelar Consulta</h1>
    <p>Tem certeza que deseja cancelar esta consulta?</p>

    <ul>
        <li><strong>Data e Hora:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->translatedFormat('d/m/Y H:i') }}</li>
        <li><strong>Paciente:</strong> {{ $appointment->patient_name ?? "ID {$appointment->patient_id}" }}</li>
        <li><strong>Médico:</strong> {{ $appointment->doctor_name ?? "ID {$appointment->doctor_id}" }}</li>
    </ul>

    <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btnDanger">Confirmar Cancelamento</button>
    </form>

    <a href="{{ route('appointments.index') }}" class="backLink">Voltar</a>
</div>
@endsection
