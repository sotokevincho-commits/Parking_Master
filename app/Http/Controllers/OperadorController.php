<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OperadorController extends Controller
{
    private function obtenerRolOperador(): Rol
    {
        return Rol::firstOrCreate(['tipo_rol' => 'Operador']);
    }

    public function index()
    {
        $rolOperador = $this->obtenerRolOperador();
        $operadores = Usuario::where('id_rol', $rolOperador->id_rol)
            ->orderByDesc('idUsuario')
            ->get();

        return view('parking.operadores.index', compact('operadores'));
    }

    public function create()
    {
        return view('parking.operadores.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'     => ['required', 'string', 'max:100'],
            'documento'  => ['required', 'numeric', 'digits_between:5,20', 'unique:usuario,documento'],
            'correo'     => ['required', 'email', 'max:100', 'unique:usuario,correo', 'unique:users,email'],
            'telefono'   => ['nullable', 'numeric', 'digits_between:7,15'],
            'contrasena' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $rolOperador = $this->obtenerRolOperador();
        $passwordHash = Hash::make($datos['contrasena']);

        DB::transaction(function () use ($datos, $rolOperador, $passwordHash) {
            Usuario::create([
                'id_rol'     => $rolOperador->id_rol,
                'nombre'     => $datos['nombre'],
                'documento'  => $datos['documento'],
                'contrasena' => $passwordHash,
                'correo'     => $datos['correo'],
                'telefono'   => $datos['telefono'] ?? null,
            ]);

            User::create([
                'name'     => $datos['nombre'],
                'email'    => $datos['correo'],
                'password' => $passwordHash,
            ]);
        });

        return redirect()
            ->route('operadores.index')
            ->with('success', 'Operador registrado correctamente.');
    }

    public function edit(Usuario $operador)
    {
        $rolOperador = $this->obtenerRolOperador();
        abort_if($operador->id_rol !== $rolOperador->id_rol, 404);

        return view('parking.operadores.edit', compact('operador'));
    }

    public function update(Request $request, Usuario $operador)
    {
        $rolOperador = $this->obtenerRolOperador();
        abort_if($operador->id_rol !== $rolOperador->id_rol, 404);

        $userAuth = User::where('email', $operador->correo)->first();

        $datos = $request->validate([
            'nombre'     => ['required', 'string', 'max:100'],
            'documento'  => ['required', 'numeric', 'digits_between:5,20', Rule::unique('usuario', 'documento')->ignore($operador->idUsuario, 'idUsuario')],
            'correo'     => [
                'required',
                'email',
                'max:100',
                Rule::unique('usuario', 'correo')->ignore($operador->idUsuario, 'idUsuario'),
                Rule::unique('users', 'email')->ignore($userAuth?->id),
            ],
            'telefono'   => ['nullable', 'numeric', 'digits_between:7,15'],
            'contrasena' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($datos, $operador, $userAuth) {
            $operador->nombre    = $datos['nombre'];
            $operador->documento = $datos['documento'];
            $operador->correo    = $datos['correo'];
            $operador->telefono  = $datos['telefono'] ?? null;

            $passwordHash = null;
            if (!empty($datos['contrasena'])) {
                $passwordHash = Hash::make($datos['contrasena']);
                $operador->contrasena = $passwordHash;
            }

            $operador->save();

            if ($userAuth) {
                $userAuth->name  = $datos['nombre'];
                $userAuth->email = $datos['correo'];
                if ($passwordHash) {
                    $userAuth->password = $passwordHash;
                }
                $userAuth->save();
            }
        });

        return redirect()
            ->route('operadores.index')
            ->with('success', 'Datos del operador actualizados.');
    }

    public function destroy(Usuario $operador)
    {
        $rolOperador = $this->obtenerRolOperador();
        abort_if($operador->id_rol !== $rolOperador->id_rol, 404);

        DB::transaction(function () use ($operador) {
            User::where('email', $operador->correo)->delete();
            $operador->delete();
        });

        return redirect()
            ->route('operadores.index')
            ->with('success', 'Cuenta de operador eliminada.');
    }
}