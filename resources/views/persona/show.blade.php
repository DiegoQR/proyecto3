@extends('layouts.master')

@section('content')

    <h1>{{ $nombre }}</h1>

    <p>Detalles de la persona</p>

    <ul>
        <li><strong>Nombre:</strong> {{ $nombre }}</li>
        <li><strong>Apellido Paterno:</strong> {{ $paterno }}</li>
        <li><strong>Apellido Materno:</strong> {{ $materno }}</li>
        <li><strong>DNI:</strong> {{ $dni }}</li>
        <li><strong>Fecha de Nacimiento:</strong> {{ $fecha_nacimiento }}</li>
        <li><strong>Dirección:</strong> {{ $direccion }}</li>
        <li><strong>Teléfono Celular:</strong> {{ $telefono_celular }}</li>
        <li><strong>Teléfono Fijo:</strong> {{ $telefono_fijo }}</li>
        <li><strong>Zona:</strong> {{ $zona }}</li>
        <li><strong>Email:</strong> {{ $email }}</li>
    </ul>

    <a href="{{ route('personas.index') }}">Volver</a>
    <a href="{{ route('personas.edit', $id) }}">Editar</a>

    <form action="{{ route('personas.destroy', $id) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar esta persona?');">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
    </form>
@endsection