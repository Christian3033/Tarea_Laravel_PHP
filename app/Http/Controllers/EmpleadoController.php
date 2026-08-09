<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Models\Empleado;
use App\Models\Puesto;
use Illuminate\Http\Request;
use Throwable;

class EmpleadoController extends Controller
{
    /**
     * Mostrar el listado de empleados.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $consulta = Empleado::with('puesto')
            ->orderByDesc('id');

        /*
         * Aplicar búsqueda solamente cuando
         * el usuario haya escrito algo.
         */
        if ($buscar !== '') {

            $consulta->where(function ($query) use ($buscar) {

                $query->where(
                    'codigo',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhere(
                    'nombres',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhere(
                    'apellidos',
                    'like',
                    '%' . $buscar . '%'
                )
                ->orWhereHas(
                    'puesto',
                    function ($queryPuesto) use ($buscar) {

                        $queryPuesto->where(
                            'puesto',
                            'like',
                            '%' . $buscar . '%'
                        );
                    }
                );
            });
        }

        /*
         * Mostrar 10 empleados por página
         * y conservar el término de búsqueda.
         */
        $empleados = $consulta
            ->paginate(10)
            ->withQueryString();

        return view(
            'empleados.index',
            compact('empleados', 'buscar')
        );
    }

    /**
     * Mostrar el formulario para registrar.
     */
    public function create()
    {
        $puestos = Puesto::orderBy('puesto')->get();

        return view(
            'empleados.create',
            compact('puestos')
        );
    }

    /**
     * Registrar un nuevo empleado.
     */
    public function store(StoreEmpleadoRequest $request)
    {
        try {

            Empleado::create(
                $request->validated()
            );

            return redirect()
                ->route('empleados.index')
                ->with(
                    'success',
                    'Empleado registrado correctamente.'
                );

        } catch (Throwable $error) {

            report($error);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'No se pudo completar la operación.'
                );
        }
    }

    /**
     * Mostrar los datos de un empleado.
     */
    public function show(Empleado $empleado)
    {
        $empleado->load('puesto');

        return view(
            'empleados.show',
            compact('empleado')
        );
    }

    /**
     * Mostrar el formulario para modificar.
     */
    public function edit(Empleado $empleado)
    {
        $puestos = Puesto::orderBy('puesto')->get();

        return view(
            'empleados.edit',
            compact('empleado', 'puestos')
        );
    }

    /**
     * Modificar un empleado.
     */
    public function update(
        UpdateEmpleadoRequest $request,
        Empleado $empleado
    ) {
        try {

            $empleado->update(
                $request->validated()
            );

            return redirect()
                ->route('empleados.index')
                ->with(
                    'success',
                    'Empleado modificado correctamente.'
                );

        } catch (Throwable $error) {

            report($error);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'No se pudo completar la operación.'
                );
        }
    }

    /**
     * Eliminar un empleado.
     */
    public function destroy(Empleado $empleado)
    {
        try {

            $empleado->delete();

            return redirect()
                ->route('empleados.index')
                ->with(
                    'success',
                    'Empleado eliminado correctamente.'
                );

        } catch (Throwable $error) {

            report($error);

            return redirect()
                ->route('empleados.index')
                ->with(
                    'error',
                    'No se pudo completar la operación.'
                );
        }
    }
}