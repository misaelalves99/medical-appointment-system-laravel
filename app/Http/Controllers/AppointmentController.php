<?php
// app/Http/Controllers/AppointmentController.php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Services\AppointmentService;

class AppointmentController extends Controller
{
    protected AppointmentService $service;

    public function __construct(AppointmentService $service)
    {
        $this->service = $service;
    }

    /**
     * Lista todas as consultas com filtro de pesquisa
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $appointments = $this->service->all($search);

        $patients = Patient::all();
        $doctors = Doctor::all();

        return view('appointments.index', compact('appointments', 'patients', 'doctors'));
    }

    /**
     * Exibe o formulário de criação de agendamento
     */
    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    /**
     * Armazena um novo agendamento
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'appointment_date' => 'required|date',
            'status' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $this->service->create($data);

        return redirect()->route('appointments.index')->with('success', 'Agendamento criado com sucesso!');
    }

    /**
     * Exibe detalhes de uma consulta específica
     */
    public function show(Appointment $appointment)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();

        return view('appointments.show', compact('appointment', 'patients', 'doctors'));
    }

    /**
     * Exibe o formulário de edição
     */
    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();

        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    /**
     * Atualiza um agendamento existente
     */
    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'appointment_date' => 'required|date',
            'status' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $this->service->update($appointment, $data);

        return redirect()->route('appointments.index')->with('success', 'Agendamento atualizado com sucesso!');
    }

    /**
     * Exibe página de confirmação de exclusão
     */
    public function confirmDelete(Appointment $appointment)
    {
        return view('appointments.delete', compact('appointment'));
    }

    /**
     * Exclui o agendamento
     */
    public function destroy(Appointment $appointment)
    {
        $this->service->delete($appointment);

        return redirect()->route('appointments.index')->with('success', 'Agendamento excluído com sucesso!');
    }

    /**
     * Confirma a consulta
     */
    public function confirm(Appointment $appointment)
    {
        $this->service->confirm($appointment);

        return redirect()->route('appointments.index')->with('success', 'Agendamento confirmado!');
    }

    /**
     * Cancela a consulta
     */
    public function cancel(Appointment $appointment)
    {
        $this->service->cancel($appointment);

        return redirect()->route('appointments.index')->with('success', 'Agendamento cancelado!');
    }
}
