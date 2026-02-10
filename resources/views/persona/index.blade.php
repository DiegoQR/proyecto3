@extends ('layouts.master')

@section ('content')

    <h1>Personas</h1>

    <p>Lista de todas las personas</p>

    <a href="{{ route('personas.create') }}">Crear Nueva Persona</a>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($personas as $persona)
                    <tr>
                        <td>{{ $persona->nombre_corto }}</td>

                        <td>
                            <a href="{{ route('personas.show', $persona->id) }}">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection