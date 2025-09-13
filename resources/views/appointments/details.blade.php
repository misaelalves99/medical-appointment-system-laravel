<!-- resources/views/appointments/details.blade.php -->

@extends('layouts.app')

@section('title', 'Detalhes da Consulta')

@push('styles')
    @vite(['resources/css/appointments/details.css'])
@endpush

@section('content')
<div class="appointmentDetailsContainer">
    <h1>Detalhes da Consulta</h1>

    <div class="infoRow">
        <span class="infoLabel">Paciente</span>
        <span class="infoValue">{{ $appointment->patient_name }}</span>
    </div>

    <div class="infoRow">
        <span class="infoLabel">Médico</span>
        <span class="infoValue">{{ $appointment->doctor_name }}</span>
    </div>

    <div class="infoRow">
        <span class="infoLabel">Data e Hora</span>
        <span class="infoValue">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y H:i') }}</span>
    </div>

    <div class="infoRow">
        <span class="infoLabel">Status</span>
        <span class="infoValue">
            @php
                switch($appointment->status) {
                    case 1: echo 'Agendada'; break;
                    case 2: echo 'Confirmada'; break;
                    case 3: echo 'Cancelada'; break;
                    case 4: echo 'Concluída'; break;
                    default: echo 'Desconhecido'; break;
                }
            @endphp
        </span>
    </div>

    @if(!empty($appointment->notes))
        <div class="notes">
            <strong>Observações:</strong> {{ $appointment->notes }}
        </div>
    @endif

    <div class="actions">
        <a href="{{ route('appointments.edit', $appointment->id) }}">Editar</a>
        <a href="{{ route('appointments.index') }}">Voltar</a>
    </div>
</div>
@endsection
