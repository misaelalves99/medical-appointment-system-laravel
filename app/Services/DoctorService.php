<?php
// app/Services/DoctorService.php

namespace App\Services;

use App\Models\Doctor;

class DoctorService
{
    /**
     * Retorna todos os médicos, opcionalmente filtrando por search.
     *
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all(string $search = '')
    {
        $query = Doctor::query();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('crm', 'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%")
                  ->orWhereRaw("CASE WHEN is_active THEN 'Sim' ELSE 'Não' END LIKE ?", ["%{$search}%"]);
            });
        }

        return $query->orderBy('id', 'asc')->get();
    }

    /**
     * Retorna um médico pelo ID.
     *
     * @param int $id
     * @return Doctor|null
     */
    public function find(int $id): ?Doctor
    {
        return Doctor::find($id);
    }

    /**
     * Cria um novo médico.
     *
     * @param array $data
     * @return Doctor
     */
    public function create(array $data): Doctor
    {
        return Doctor::create($data);
    }

    /**
     * Atualiza um médico existente.
     *
     * @param Doctor $doctor
     * @param array $data
     * @return Doctor
     */
    public function update(Doctor $doctor, array $data): Doctor
    {
        $doctor->update($data);
        return $doctor;
    }

    /**
     * Exclui um médico.
     *
     * @param Doctor $doctor
     * @return void
     */
    public function delete(Doctor $doctor): void
    {
        $doctor->delete();
    }
}
