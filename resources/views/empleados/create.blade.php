@extends('layouts.app')

@section('title', 'Registrar empleado')

@section('content')

<div class="card">

    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h2 class="h5 mb-1">
                    Registrar empleado
                </h2>

                <p class="text-secondary small mb-0">
                    Complete la información del nuevo empleado.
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

        <form
            action="{{ route('empleados.store') }}"
            method="POST"
        >

            @csrf

            <div class="row g-3">

                {{-- CÓDIGO --}}
                <div class="col-md-4">

                    <label
                        for="codigo"
                        class="form-label required"
                    >
                        Código
                    </label>

                    <input
                        type="text"
                        name="codigo"
                        id="codigo"
                        class="form-control @error('codigo') is-invalid @enderror"
                        value="{{ old('codigo') }}"
                        maxlength="20"
                        placeholder="Ejemplo: E001"
                    >

                    @error('codigo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- NOMBRES --}}
                <div class="col-md-4">

                    <label
                        for="nombres"
                        class="form-label required"
                    >
                        Nombres
                    </label>

                    <input
                        type="text"
                        name="nombres"
                        id="nombres"
                        class="form-control @error('nombres') is-invalid @enderror"
                        value="{{ old('nombres') }}"
                        maxlength="60"
                        placeholder="Ejemplo: María Fernanda"
                    >

                    @error('nombres')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- APELLIDOS --}}
                <div class="col-md-4">

                    <label
                        for="apellidos"
                        class="form-label required"
                    >
                        Apellidos
                    </label>

                    <input
                        type="text"
                        name="apellidos"
                        id="apellidos"
                        class="form-control @error('apellidos') is-invalid @enderror"
                        value="{{ old('apellidos') }}"
                        maxlength="60"
                        placeholder="Ejemplo: López García"
                    >

                    @error('apellidos')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- DIRECCIÓN --}}
                <div class="col-md-6">

                    <label
                        for="direccion"
                        class="form-label"
                    >
                        Dirección
                    </label>

                    <input
                        type="text"
                        name="direccion"
                        id="direccion"
                        class="form-control @error('direccion') is-invalid @enderror"
                        value="{{ old('direccion') }}"
                        maxlength="100"
                        placeholder="Ejemplo: Zona 5, Guatemala"
                    >

                    @error('direccion')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- TELÉFONO --}}
                <div class="col-md-6">

                    <label
                        for="telefono"
                        class="form-label"
                    >
                        Teléfono
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        id="telefono"
                        class="form-control @error('telefono') is-invalid @enderror"
                        value="{{ old('telefono') }}"
                        maxlength="8"
                        inputmode="numeric"
                        placeholder="Ejemplo: 55551234"
                    >

                    @error('telefono')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- FECHA DE NACIMIENTO --}}
                <div class="col-md-6">

                    <label
                        for="fecha_nacimiento"
                        class="form-label required"
                    >
                        Fecha de nacimiento
                    </label>

                    <input
                        type="date"
                        name="fecha_nacimiento"
                        id="fecha_nacimiento"
                        class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                        value="{{ old('fecha_nacimiento') }}"
                        max="{{ date('Y-m-d') }}"
                    >

                    @error('fecha_nacimiento')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PUESTO --}}
                <div class="col-md-6">

                    <label
                        for="id_puesto"
                        class="form-label required"
                    >
                        Puesto
                    </label>

                    <select
                        name="id_puesto"
                        id="id_puesto"
                        class="form-select @error('id_puesto') is-invalid @enderror"
                    >

                        <option value="">
                            Seleccione un puesto
                        </option>

                        @foreach($puestos as $puesto)

                            <option
                                value="{{ $puesto->id }}"
                                {{ old('id_puesto') == $puesto->id ? 'selected' : '' }}
                            >
                                {{ $puesto->puesto }}
                            </option>

                        @endforeach

                    </select>

                    @error('id_puesto')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="{{ route('empleados.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Registrar empleado
                </button>

            </div>

        </form>

    </div>

</div>

@endsection