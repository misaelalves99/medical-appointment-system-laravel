<!-- resources/views/appointments/delete.blade.php -->

@extends('layouts.app')

@section('title', 'Excluir Consulta')

@push('styles')
    @vite(['resources/css/appointments/delete.css'])
@endpush

@section('content')
<div class="container">
    <h1>Confirmar Exclusão</h1>

    <p>
        Tem certeza de que deseja excluir o agendamento de
        <strong>{{ $appointment->patient_name }}</strong> com
        <strong>{{ $appointment->doctor_name }}</strong> no dia
        <strong>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</strong>
        às <strong>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('H:i') }}</strong>?
    </p>

    <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="deleteButton">Excluir</button>
        <a href="{{ route('appointments.index') }}" class="cancelButton">Cancelar</a>
    </form>
</div>
@endsection
