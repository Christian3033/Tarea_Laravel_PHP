@extends('layouts.app')

@section('title', 'Detalle del empleado')

@section('content')

<div class="card">

    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h2 class="h5 mb-1">
                    Detalle del empleado
                </h2>

                <p class="text-secondary small mb-0">
                    Información registrada del empleado.
                </p>
            </div>

            <a
                href="{{ route('empleados.index') }}"
                class="btn btn-outline-secondary"
            >
                Regresar
            </a>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">
                <strong>Código:</strong>

                <div class="mt-1">
                    {{ $empleado->codigo }}
                </div>
            </div>

            <div class="col-md-4">
                <strong>Nombres:</strong>

                <div class="mt-1">
                    {{ $empleado->nombres }}
                </div>
            </div>

            <div class="col-md-4">
                <strong>Apellidos:</strong>

                <div class="mt-1">
                    {{ $empleado->apellidos }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Dirección:</strong>

                <div class="mt-1">
                    {{ $empleado->direccion ?: 'No registrada' }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Teléfono:</strong>

                <div class="mt-1">
                    {{ $empleado->telefono ?: 'No registrado' }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Fecha de nacimiento:</strong>

                <div class="mt-1">
                    {{ $empleado->fecha_nacimiento }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Puesto:</strong>

                <div class="mt-1">
                    {{ $empleado->puesto->puesto }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Fecha de creación:</strong>

                <div class="mt-1">
                    {{ $empleado->created_at }}
                </div>
            </div>

            <div class="col-md-6">
                <strong>Última modificación:</strong>

                <div class="mt-1">
                    {{ $empleado->updated_at }}
                </div>
            </div>

        </div>

    </div>

    <div class="card-footer bg-white">

        <div class="d-flex justify-content-end gap-2">

            <a
                href="{{ route('empleados.index') }}"
                class="btn btn-outline-secondary"
            >
                Regresar
            </a>

            <a
                href="{{ route('empleados.edit', $empleado) }}"
                class="btn btn-success"
            >
                Editar empleado
            </a>

        </div>

    </div>

</div>

@endsection