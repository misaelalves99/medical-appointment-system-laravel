<!-- resources/views/patients/history.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/patients/history.css'])
@endpush

@section('title', 'Histórico do Paciente')

@section('content')
<div class="patientHistoryContainer">
    @if (!$patient)
        <h1>Histórico do Paciente</h1>
        <p>Paciente não encontrado.</p>
        <a href="{{ route('patients.index') }}">
            <button class="backLink">Voltar</button>
        </a>
    @else
        <h1>Histórico de {{ $patient->name }}</h1>

        @php
            $sortedHistory = $patient->history->sortByDesc('recordDate');
        @endphp

        @if ($sortedHistory->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Notas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sortedHistory as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->recordDate)->format('d/m/Y') }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Nenhum histórico registrado para este paciente.</p>
        @endif

        <a href="{{ route('patients.index') }}">
            <button class="backLink">Voltar para a Lista</button>
        </a>
    @endif
</div>
