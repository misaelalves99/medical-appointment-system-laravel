<!-- resources/views/components/appointments/calendar.blade.php -->

@props(['appointments'])

@php
    use App\Models\Appointment;

    $statusToString = function($status) {
        return match($status) {
            Appointment::STATUS_SCHEDULED => 'Agendada',
            Appointment::STATUS_CONFIRMED => 'Confirmada',
            Appointment::STATUS_CANCELLED => 'Cancelada',
            Appointment::STATUS_COMPLETED => 'Concluída',
            default => 'Desconhecido',
        };
    };

    $sortedAppointments = $appointments->sortBy('appointment_date');
@endphp

<div class="calendarContainer">
    <h1>Calendário de Consultas</h1>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Hora</th>
                <th>Paciente</th>
                <th>Médico</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sortedAppointments as $a)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($a->appointment_date)->translatedFormat('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->appointment_date)->format('H:i') }}</td>
                    <td>{{ $a->patient_name ?? "ID {$a->patient_id}" }}</td>
                    <td>{{ $a->doctor_name ?? "ID {$a->doctor_id}" }}</td>
                    <td>{{ $statusToString($a->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:1rem;">
                        Nenhuma consulta cadastrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('appointments.index') }}" class="backLink">Voltar</a>
</div>
