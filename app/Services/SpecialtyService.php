<?php
// app/Services/SpecialtyService.php

namespace App\Services;

use App\Models\Specialty;

class SpecialtyService
{
    // Retorna todas as especialidades
    public function all()
    {
        return Specialty::all();
    }

    // Retorna uma especialidade pelo ID
    public function find(int $id): ?Specialty
    {
        return Specialty::find($id);
    }

    // Cria uma nova especialidade
    public function create(string $name): Specialty
    {
        return Specialty::create(['name' => $name]);
    }

    // Atualiza uma especialidade existente
    public function update(Specialty $specialty, string $name): Specialty
    {
        $specialty->update(['name' => $name]);
        return $specialty;
    }

    // Remove uma especialidade
    public function delete(Specialty $specialty): void
    {
        $specialty->delete();
    }
}
