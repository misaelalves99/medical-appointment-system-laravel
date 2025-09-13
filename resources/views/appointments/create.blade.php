<!-- resources/views/appointments/create.blade.php -->

@extends('layouts.app')

@section('title', 'Nova Consulta')

@push('styles')
    @vite(['resources/css/appointments/create.css'])
@endpush

@section('content')
<div class="createAppointmentContainer">
    <h1>Nova Consulta</h1>

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf

        {{-- Paciente --}}
        <div class="form-group">
            <label for="patient_id">Paciente</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">-- Selecione o paciente --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Médico --}}
        <div class="form-group">
            <label for="doctor_id">Médico</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="">-- Selecione o médico --</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Data e hora --}}
        <div class="form-group">
            <label for="appointment_date">Data da Consulta</label>
            <input type="datetime-local" name="appointment_date" id="appointment_date" required>
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="">-- Selecione o status --</option>
                <option value="1">Agendado</option>
                <option value="2">Confirmado</option>
                <option value="3">Cancelado</option>
            </select>
        </div>

        {{-- Observações --}}
        <div class="form-group">
            <label for="notes">Observações</label>
            <textarea name="notes" id="notes" rows="4"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit">Salvar</button>
            <a href="{{ route('appointments.index') }}" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
