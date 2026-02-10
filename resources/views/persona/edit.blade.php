@extends ('layouts.master')

@section ('content')
    <h1>Editar Persona</h1>

    <form action="{{ route('personas.update', $id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="{{ $nombre }}" required>
        </div>

        <div>
            <label for="nombre_corto">Nombre Corto:</label>
            <input type="text" id="nombre_corto" name="nombre_corto" value="{{ $nombre_corto }}" required>
        </div>

        <div>
            <label for="paterno">Apellido Paterno:</label>
            <input type="text" id="paterno" name="paterno" value="{{ $paterno }}" required>
        </div>

        <div>
            <label for="materno">Apellido Materno:</label>
            <input type="text" id="materno" name="materno" value="{{ $materno }}" required>
        </div>

        <div>
            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" value="{{ $dni }}" required>
        </div>

        <div>
            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ $fecha_nacimiento }}" required>
        </div>

        <div>
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="{{ $direccion }}">
        </div>

        <div>
            <label for="telefono_celular">Teléfono Celular:</label>
            <input type="text" id="telefono_celular" name="telefono_celular" value="{{ $telefono_celular }}">
        </div>

        <div>
            <label for="telefono_fijo">Teléfono Fijo:</label>
            <input type="text" id="telefono_fijo" name="telefono_fijo" value="{{ $telefono_fijo }}">
        </div>

        <div>
            <label for="zona">Zona:</label>
            <input type="text" id="zona" name="zona" value="{{ $zona }}">
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $email }}">
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('personas.index') }}">Volver</a>
    </form>
@endsection