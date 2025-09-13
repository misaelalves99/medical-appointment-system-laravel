<?php
// app/Services/AppointmentService.php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Collection;

class AppointmentService
{
    /**
     * Retorna todos os agendamentos, opcionalmente filtrando por pesquisa.
     *
     * @param string|null $search
     * @return Collection
     */
    public function all(?string $search = null): Collection
    {
        $query = Appointment::query();

        if ($search) {
            $search = strtolower($search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(id) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(notes) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(patient_id) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(doctor_id) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('DATE(appointment_date) LIKE ?', ["%{$search}%"]);
            });
        }

        return $query->orderBy('appointment_date', 'asc')->get();
    }

    /**
     * Retorna um agendamento pelo ID
     */
    public function find(int $id): ?Appointment
    {
        return Appointment::find($id);
    }

    /**
     * Cria um novo agendamento
     */
    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    /**
     * Atualiza um agendamento existente
     */
    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);
        return $appointment;
    }

    /**
     * Remove um agendamento
     */
    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }

    /**
     * Confirma um agendamento
     */
    public function confirm(Appointment $appointment): Appointment
    {
        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);
        return $appointment;
    }

    /**
     * Cancela um agendamento
     */
    public function cancel(Appointment $appointment): Appointment
    {
        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);
        return $appointment;
    }
}
