<?php
// app/Services/PatientService.php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;

class PatientService
{
    /**
     * Retorna todos os pacientes, opcionalmente filtrando por search
     */
    public function all(string $search = null): Collection
    {
        $query = Patient::query();

        if ($search) {
            $searchTerm = strtolower($search);
            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(cpf) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('CAST(id AS CHAR) LIKE ?', ["%{$searchTerm}%"]);
            });
        }

        return $query->orderBy('id', 'asc')->get();
    }

    /**
     * Cria um novo paciente
     */
    public function create(array $data): Patient
    {
        return Patient::create($data);
    }

    /**
     * Atualiza um paciente existente
     */
    public function update(Patient $patient, array $data): Patient
    {
        $patient->update($data);
        return $patient;
    }

    /**
     * Remove um paciente
     */
    public function delete(Patient $patient): void
    {
        $patient->delete();
    }

    /**
     * Atualiza o caminho da foto de perfil
     */
    public function updateProfilePicture(Patient $patient, string $path): Patient
    {
        $patient->update(['profile_picture_path' => $path]);
        return $patient;
    }

    /**
     * Retorna o histórico do paciente
     */
    public function getHistory(Patient $patient)
    {
        return $patient->history()->orderBy('record_date', 'desc')->get();
    }
}
