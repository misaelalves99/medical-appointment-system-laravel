<?php
// app/Http/Controllers/SpecialtyController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
use App\Services\SpecialtyService;

class SpecialtyController extends Controller
{
    protected SpecialtyService $service;

    public function __construct(SpecialtyService $service)
    {
        $this->service = $service;
    }

    // Lista todas as especialidades
    public function index(Request $request)
    {
        $specialties = $this->service->all();

        // Filtro simples por nome ou ID
        if ($filter = $request->get('filter')) {
            $specialties = $specialties->filter(function ($s) use ($filter) {
                return str_contains(strtolower($s->name), strtolower($filter)) || str_contains((string)$s->id, $filter);
            })->sortBy('id');
        }

        return view('specialties.index', compact('specialties'));
    }

    // Página de criação
    public function create()
    {
        return view('specialties.create');
    }

    // Armazena nova especialidade
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:specialties,name',
        ]);

        $this->service->create($data['name']);

        return redirect()->route('specialties.index')->with('success', 'Especialidade adicionada com sucesso!');
    }

    // Página de edição
    public function edit(Specialty $specialty)
    {
        return view('specialties.edit', compact('specialty'));
    }

    // Atualiza especialidade
    public function update(Request $request, Specialty $specialty)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:specialties,name,' . $specialty->id,
        ]);

        $this->service->update($specialty, $data['name']);

        return redirect()->route('specialties.index')->with('success', 'Especialidade atualizada com sucesso!');
    }

    // Página de detalhes (show)
    public function show(Specialty $specialty)
    {
        return view('specialties.details', compact('specialty'));
    }

    // Página de confirmação de exclusão
    public function delete(Specialty $specialty)
    {
        return view('specialties.delete', compact('specialty'));
    }

    // Remove especialidade
    public function destroy(Specialty $specialty)
    {
        $this->service->delete($specialty);

        return redirect()->route('specialties.index')->with('success', 'Especialidade removida com sucesso!');
    }
}
