<!-- resources/views/errors/error.blade.php -->

@extends('layouts.app')

@push('styles')
    @vite(['resources/css/error/error-page.css'])
@endpush

@section('content')
    <div class="error-container">
        <h1>Ocorreu um erro</h1>
        <p>Desculpe, ocorreu um erro ao processar sua solicitação.</p>
        <a href="{{ url('/') }}">Voltar para a Home</a>
    </div>
@endsection
