@extends('layouts.auth')

@section('title')
    Administra tus Presupuestos y Gastos
@endsection

@section('auth-contents')
    <h1 class="text-3xl font-bold text-center mb-0">Bienvenido a CashTracker</h1>
    <p class="mt-5 text-lg text-center text-gray-600">Administra tus presupuestos y gastos de manera eficiente y sencilla. ¡Comienza a organizar tus finanzas hoy mismo!</p>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
@endsection
