<?php
// app/Http/Controllers/DoctorController.php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Services\DoctorService;
use App\Models\Specialty; // Para listar especialidades no create/edit

class DoctorController extends Controller
{
    protected DoctorService $service;

    public function __construct(DoctorService $service)
    {
        $this->service = $service;
    }

    /**
     * Exibe a lista de médicos.
     */
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $doctors = $this->service->all($search); // Permite filtrar pelo search
        return view('doctors.index', compact('doctors', 'search'));
    }

    /**
     * Exibe o formulário para criar um médico.
     */
    public function create()
    {
        $specialties = Specialty::all(); // Para select de especialidades
        return view('doctors.create', compact('specialties'));
    }

    /**
     * Salva o médico criado.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'crm' => 'required|string|unique:doctors,crm',
            'specialty' => 'required|string',
            'email' => 'required|email|unique:doctors,email',
            'phone' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $this->service->create($data);

        return redirect()->route('doctors.index')->with('success', 'Médico adicionado com sucesso!');
    }

    /**
     * Exibe detalhes de um médico.
     */
    public function show(Doctor $doctor)
    {
        return view('doctors.details', compact('doctor'));
    }

    /**
     * Exibe o formulário para editar um médico.
     */
    public function edit(Doctor $doctor)
    {
        $specialties = Specialty::all(); // Para select de especialidades
        return view('doctors.edit', compact('doctor', 'specialties'));
    }

    /**
     * Atualiza os dados do médico.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'crm' => 'required|string|unique:doctors,crm,' . $doctor->id,
            'specialty' => 'required|string',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $this->service->update($doctor, $data);

        return redirect()->route('doctors.index')->with('success', 'Médico atualizado com sucesso!');
    }

    /**
     * Exibe página de confirmação de exclusão.
     */
    public function confirmDelete(Doctor $doctor)
    {
        return view('doctors.delete', compact('doctor'));
    }

    /**
     * Exclui um médico.
     */
    public function destroy(Doctor $doctor)
    {
        $this->service->delete($doctor);

        return redirect()->route('doctors.index')->with('success', 'Médico excluído com sucesso!');
    }
}
