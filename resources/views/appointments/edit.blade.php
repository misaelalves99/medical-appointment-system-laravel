<!-- resources/views/appointments/edit.blade.php -->

@extends('layouts.app')

@section('title', 'Editar Consulta')

@push('styles')
    @vite(['resources/css/appointments/edit.css'])
@endpush

@section('content')
<div class="editAppointmentContainer">
    <h1>Editar Consulta</h1>
    <form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Paciente --}}
        <div class="form-group">
            <label for="patientId">Paciente</label>
            <select id="patientId" name="patient_id" required>
                <option value="">-- Selecione o paciente --</option>
                @foreach($patients as $p)
                    <option value="{{ $p->id }}" {{ $appointment->patient_id == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Médico --}}
        <div class="form-group">
            <label for="doctorId">Médico</label>
            <select id="doctorId" name="doctor_id" required>
                <option value="">-- Selecione o médico --</option>
                @foreach($doctors as $d)
                    <option value="{{ $d->id }}" {{ $appointment->doctor_id == $d->id ? 'selected' : '' }}>
                        {{ $d->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Data e hora --}}
        <div class="form-group">
            <label for="appointmentDate">Data da Consulta</label>
            <input type="datetime-local" id="appointmentDate" name="appointment_date"
                   value="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i') }}" required>
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="">-- Selecione o status --</option>
                <option value="1" {{ $appointment->status == 1 ? 'selected' : '' }}>Agendada</option>
                <option value="2" {{ $appointment->status == 2 ? 'selected' : '' }}>Confirmada</option>
                <option value="3" {{ $appointment->status == 3 ? 'selected' : '' }}>Cancelada</option>
                <option value="4" {{ $appointment->status == 4 ? 'selected' : '' }}>Concluída</option>
            </select>
        </div>

        {{-- Observações --}}
        <div class="form-group">
            <label for="notes">Observações</label>
            <textarea id="notes" name="notes" rows="4">{{ $appointment->notes }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit">Salvar</button>
            <a href="{{ route('appointments.index') }}" class="backLink">Cancelar</a>
        </div>
    </form>
</div>
@endsection
