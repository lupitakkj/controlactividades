<?php

namespace App\Http\Controllers;

use App\Mail\NuevoUsuarioMail;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Throwable;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAdministrator($request);

        $usuarios = User::with('roles')->get(['id', 'name', 'email']);
        $roles = Role::where('guard_name', 'web')->orderBy('id')->get();

        return response()->view('usuarios.index', compact('usuarios', 'roles'))
            ->header('Cache-Control', 'private, no-store, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function store(Request $request): JsonResponse
    {
        $this->requireAdministrator($request);

        try {
            $datos = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', 'string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
                'password' => ['required', 'string', 'ascii', 'min:12', 'max:64'],
            ]);

            // El mismo valor que revisa el administrador se guarda solamente como hash.
            $passwordTemporal = $datos['password'];
            $user = DB::transaction(function () use ($datos, $passwordTemporal) {
                $role = Role::where('name', $datos['role'])->where('guard_name', 'web')->firstOrFail();
                $user = User::create([
                    'name' => $datos['name'],
                    'email' => $datos['email'],
                    'password' => Hash::make($passwordTemporal),
                ]);
                $user->assignRole($role);

                return $user;
            });
        } catch (ValidationException $exception) {
            return $this->privateJson([
                'message' => 'Revisa los campos indicados.',
                'errors' => $exception->errors(),
            ], 422);
        } catch (Throwable $exception) {
            // No publicar detalles de excepciones o solicitudes que contienen contraseñas.
            return $this->privateJson(['message' => 'No se pudo crear el usuario. Intenta nuevamente.'], 500);
        }

        $mailSent = $this->sendWelcomeEmail($user, $passwordTemporal);

        return $this->privateJson([
            'message' => $mailSent
                ? 'Usuario creado y correo enviado. Conserva la contraseña para entregarla.'
                : 'Usuario creado. No se envió correo; entrega la contraseña temporal por un canal seguro.',
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $datos['role']],
            'temporary_password' => $passwordTemporal,
            'mail_sent' => $mailSent,
        ], 201);
    }

    public function resetPassword(Request $request, string $usuario): JsonResponse
    {
        // La ruta recibe un ID escalar: no se consulta la cuenta antes de autorizar.
        $this->requireAdministrator($request);
        $passwordTemporal = Str::random(16);

        try {
            $user = DB::transaction(function () use ($usuario, $passwordTemporal) {
                $user = User::whereKey($usuario)->lockForUpdate()->firstOrFail();
                $user->forceFill([
                    'password' => Hash::make($passwordTemporal),
                    'remember_token' => Str::random(60),
                ])->save();

                return $user;
            });
        } catch (ModelNotFoundException $exception) {
            return $this->privateJson(['message' => 'El usuario no existe.'], 404);
        } catch (Throwable $exception) {
            return $this->privateJson(['message' => 'No se pudo restablecer la contraseña. Intenta nuevamente.'], 500);
        }

        return $this->privateJson([
            'message' => 'Contraseña restablecida. La anterior ya no permite iniciar sesión. Entrega la nueva por un canal seguro.',
            'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
            'temporary_password' => $passwordTemporal,
        ]);
    }

    protected function sendWelcomeEmail(User $user, string $passwordTemporal): bool
    {
        // Un mailer de log/array no debe conservar una contraseña temporal en archivos.
        $mailer = config('mail.default');
        if ($mailer !== 'smtp' || !config('mail.mailers.smtp.host') || !config('mail.from.address')) {
            return false;
        }

        try {
            Mail::mailer('smtp')->to($user->email, $user->name)->send(new NuevoUsuarioMail($user, $passwordTemporal));

            return true;
        } catch (Throwable $exception) {
            return false;
        }
    }

    private function requireAdministrator(Request $request): void
    {
        abort_unless($request->user()?->hasRole('Administrador', 'web'), 403);
    }

    private function privateJson(array $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}
