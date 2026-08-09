@extends('layouts.app')

@section('title', 'Listado de empleados')

@section('content')

<div class="card">

    <div class="card-header bg-white py-3">

        <div
            class="d-flex flex-column flex-lg-row
                   justify-content-between align-items-lg-center gap-3"
        >

            <div>
                <h2 class="h5 mb-1">
                    Listado de empleados
                </h2>

                <p class="text-secondary small mb-0">
                    Total de registros:
                    <strong>{{ $empleados->total() }}</strong>
                </p>
            </div>

            <div class="d-flex flex-column flex-md-row gap-2">

                <form
                    action="{{ route('empleados.index') }}"
                    method="GET"
                    class="d-flex gap-2"
                >

                    <input
                        type="search"
                        name="buscar"
                        class="form-control"
                        placeholder="Buscar empleado..."
                        value="{{ $buscar }}"
                    >

                    <button
                        type="submit"
                        class="btn btn-outline-primary"
                    >
                        Buscar
                    </button>

                    @if($buscar !== '')
                        <a
                            href="{{ route('empleados.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Limpiar
                        </a>
                    @endif

                </form>

                <a
                    href="{{ route('empleados.create') }}"
                    class="btn btn-primary"
                >
                    Nuevo empleado
                </a>

            </div>

        </div>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>
                        <th>Código</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono</th>
                        <th>Fecha nacimiento</th>
                        <th>Puesto</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($empleados as $empleado)

                        <tr>

                            <td>
                                {{ $empleado->codigo }}
                            </td>

                            <td>
                                {{ $empleado->nombres }}
                            </td>

                            <td>
                                {{ $empleado->apellidos }}
                            </td>

                            <td>
                                {{ $empleado->telefono ?: '-' }}
                            </td>

                            <td>
                                {{ $empleado->fecha_nacimiento }}
                            </td>

                            <td>
                                {{ $empleado->puesto->puesto }}
                            </td>

                            <td>

                                <div class="d-flex gap-1">

                                    <a
                                        href="{{ route('empleados.show', $empleado) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Ver
                                    </a>

                                    <a
                                        href="{{ route('empleados.edit', $empleado) }}"
                                        class="btn btn-sm btn-success"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('empleados.destroy', $empleado) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Está seguro de eliminar este empleado?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                        >
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="7"
                                class="text-center text-secondary py-4"
                            >
                                No se encontraron empleados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="card-footer bg-white">

        <div
            class="d-flex flex-column flex-md-row
                   justify-content-between align-items-md-center gap-3"
        >

            <div class="text-secondary small">

                Página
                <strong>{{ $empleados->currentPage() }}</strong>
                de
                <strong>{{ $empleados->lastPage() }}</strong>

                <br>

                Mostrando
                <strong>{{ $empleados->count() }}</strong>
                de
                <strong>{{ $empleados->total() }}</strong>
                registros.

            </div>

            <div>
                {{ $empleados->links() }}
            </div>

        </div>

    </div>

</div>

@endsection