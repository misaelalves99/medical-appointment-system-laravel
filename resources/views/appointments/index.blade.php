<!-- resources/views/appointments/index.blade.php -->

@extends('layouts.app')

@section('title', 'Lista de Consultas')

@push('styles')
    @vite(['resources/css/appointments/index.css'])
@endpush

@section('content')
<div class="container">
    <h1 class="title">Lista de Consultas</h1>

    <div class="actions">
        <a href="{{ route('appointments.create') }}" class="createBtn">Nova Consulta</a>

        <form method="GET" action="{{ route('appointments.index') }}">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Pesquisar por ID, data, hora, paciente, médico ou status..." 
                   class="searchInput">
        </form>
    </div>

    @if($appointments->isEmpty())
        <p>Nenhuma consulta cadastrada.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Médico</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                    @php
                        $patient = $patients->firstWhere('id', $appointment->patient_id);
                        $doctor = $doctors->firstWhere('id', $appointment->doctor_id);
                        $date = \Carbon\Carbon::parse($appointment->appointment_date);
                        $statusLabels = [
                            1 => 'Agendada',
                            2 => 'Confirmada',
                            3 => 'Cancelada',
                            4 => 'Concluída'
                        ];
                    @endphp
                    <tr>
                        <td>{{ $appointment->id }}</td>
                        <td>{{ $date->format('d/m/Y') }}</td>
                        <td>{{ $date->format('H:i') }}</td>
                        <td>{{ $patient->name ?? "ID {$appointment->patient_id}" }}</td>
                        <td>{{ $doctor->name ?? "ID {$appointment->doctor_id}" }}</td>
                        <td>{{ $statusLabels[$appointment->status] ?? 'Desconhecido' }}</td>
                        <td>
                            <a href="{{ route('appointments.show', $appointment->id) }}" class="link">Detalhes</a>
                            <a href="{{ route('appointments.edit', $appointment->id) }}" class="link">Editar</a>
                            <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="deleteBtn">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
