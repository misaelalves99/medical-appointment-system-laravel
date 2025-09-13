<?php
// app/Http/Controllers/PatientController.php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Lista de pacientes com filtro de busca
     */
    public function index(Request $request)
    {
        $search = $request->query('search', '');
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

        $patients = $query->orderBy('id', 'asc')->get();

        return view('patients.index', compact('patients', 'search'));
    }

    /**
     * Página de criação de paciente
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Armazenar paciente novo
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:patients,cpf',
            'date_of_birth' => 'required|date',
            'email' => 'required|email|unique:patients,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
        ]);

        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'Paciente adicionado com sucesso!');
    }

    /**
     * Página de edição
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Atualizar paciente
     */
    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:20|unique:patients,cpf,' . $patient->id,
            'date_of_birth' => 'required|date',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
        ]);

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Paciente atualizado com sucesso!');
    }

    /**
     * Página de detalhes do paciente
     */
    public function show(Patient $patient)
    {
        return view('patients.details', compact('patient'));
    }

    /**
     * Página de confirmação de exclusão
     */
    public function confirmDelete(Patient $patient)
    {
        return view('patients.delete', compact('patient'));
    }

    /**
     * Excluir paciente
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Paciente excluído com sucesso!');
    }

    /**
     * Página de upload de foto de perfil
     */
    public function uploadProfilePicture(Patient $patient)
    {
        return view('patients.upload_profile', compact('patient'));
    }

    /**
     * Atualiza foto de perfil
     */
    public function updateProfilePicture(Request $request, Patient $patient)
    {
        $request->validate([
            'profile_picture' => 'required|image|max:2048',
        ]);

        $path = $request->file('profile_picture')->store('patients', 'public');
        $patient->update(['profile_picture_path' => $path]);

        return redirect()->route('patients.index')->with('success', 'Foto de perfil atualizada com sucesso!');
    }

    /**
     * Histórico do paciente
     */
    public function history(Patient $patient)
    {
        $history = $patient->history()->orderBy('record_date', 'desc')->get();

        return view('patients.history', compact('patient', 'history'));
    }
}
