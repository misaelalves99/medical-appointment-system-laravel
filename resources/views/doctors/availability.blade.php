<?php
// resources/views/doctors/availability.blade.php
?>

@extends('layouts.app')

@section('title', 'Disponibilidade dos Médicos')

@push('styles')
    @vite(['resources/css/doctors/availability.css'])
@endpush

@section('content')
<div class="availabilityContainer">
    <h1>Disponibilidade dos Médicos</h1>

    <table>
        <thead>
            <tr>
                <th>Médico</th>
                <th>Data</th>
                <th>Hora Início</th>
                <th>Hora Fim</th>
                <th>Disponível</th>
            </tr>
        </thead>
        <tbody>
            @foreach($availabilities->sortBy(function($a) { return $a->date . ' ' . $a->start_time; }) as $availability)
                @php
                    $doctor = $doctors->firstWhere('id', $availability->doctor_id);
                @endphp
                <tr>
                    <td>{{ $doctor ? $doctor->name : 'ID ' . $availability->doctor_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($availability->date)->format('d/m/Y') }}</td>
                    <td>{{ $availability->start_time }}</td>
                    <td>{{ $availability->end_time }}</td>
                    <td>{{ $availability->is_available ? 'Sim' : 'Não' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('doctors.index') }}" class="backLink">Voltar</a>
</div>
@endsection
