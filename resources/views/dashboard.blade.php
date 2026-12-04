@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<header class="h-17.5 py-8 bg-white border-b border-gray-200 flex items-center justify-between px-[25px]">
    <div>
        <h1 class="m-0 text-xl text-gray-800 font-bold">Sistema de Gestion de Afiliadas</h1>

        @if ($esAdministrador)
            <p class="mt-0.5 text-xs text-gray-500 font-semibold">Tienes acceso a todos los colegios.</p>
        @else
            <p class="mt-0.5 text-xs text-gray-500 font-semibold">Colegio: {{ $usuario->colegio->nombre }}</p>
        @endif
    </div>

    <div class="flex items-center">
        <div class="flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-blue-600 text-white font-bold">
                {{ mb_strtoupper(mb_substr($usuario->nombres, 0, 1, 'UTF-8')) }}
            </div>
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-gray-900">
                    {{ $usuario->nombres }} {{ $usuario->apellidos }}
                </span>
                <span class="mt-0.5 text-xs text-gray-500">
                    Rol: {{ $usuario->rol->nombre }}
                </span>
            </div>
        </div>
    </div>
</header>
<div class="p-4 space-y-4">
    {{-- FILA 1: INDICADORES --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Afiliadas activas --}}
        <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-[#1a34c9] px-5 py-4">
            <p class="text-sm text-gray-500">Afiliadas activas</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">
                {{ number_format($afiliadasActivas) }}
            </p>
        </div>

        {{-- Afiliadas con especialidad --}}
        <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-[#0f766e] px-5 py-4">
            <p class="text-sm text-gray-500">Afiliadas con especialidad</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">
                {{ number_format($afiliadasConEspecialidad) }}
            </p>
        </div>
    </div>

    {{-- FILA 2: APORTES POR MES --}}
    <div class="bg-white rounded-xl border border-gray-200 px-4 py-4">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    Aportes verificados por mes
                </h2>
                <p class="text-sm text-gray-500">
                    Gestión {{ $year }}
                </p>
            </div>
        </div>
        <div class="h-58.75">
            <canvas
                id="graficoAportesMensuales"
                data-chart-data="{{ \Illuminate\Support\Js::encode($aportesPorMes) }}">
            </canvas>
        </div>
    </div>

    {{-- ROW 3 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Afiliadas por colegio --}}
        <div class="bg-white rounded-2xl border border-gray-200 px-5 py-4">

            <div class="mb-2">
                <h2 class="text-base font-semibold text-gray-800">
                    Afiliadas por colegio
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Distribución de afiliadas registradas por colegio.
                </p>
            </div>

            <div class="relative h-61.25">
                <canvas
                    id="graficoAfiliadasColegio"
                    data-chart-data="{{ \Illuminate\Support\Js::encode($afiliadasPorColegio) }}">
                </canvas>
            </div>
        </div>

        {{-- Aportes por colegio --}}
        <div class="bg-white rounded-2xl border border-gray-200 px-5 py-4">

            <div class="mb-2">
                <h2 class="text-base font-semibold text-gray-800">
                    Aportes totales por colegio
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Aportes verificados de la gestión {{ $year }}.
                </p>
            </div>

            <div class="relative h-61.25">
                <canvas
                    id="graficoAportesColegio"
                    data-chart-data="{{ \Illuminate\Support\Js::encode($aportesPorColegio) }}">
                </canvas>
            </div>

        </div>

    </div>
</div>
@endsection