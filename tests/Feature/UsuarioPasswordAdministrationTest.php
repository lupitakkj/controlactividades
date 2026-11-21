<?php

namespace Tests\Feature;

use App\Http\Middleware\RegistrarAuditoria;
use App\Mail\NuevoUsuarioMail;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Processors\MySqlProcessor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

final class UsuarioPasswordAdministrationTest extends TestCase
{
    private UsuarioPasswordFixtureConnection $fixture;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'usuarios_fixture',
            'database.connections' => ['usuarios_fixture' => ['driver' => 'usuarios_fixture']],
            'session.driver' => 'array', 'cache.default' => 'array', 'mail.default' => 'log',
        ]);
        $this->fixture = new UsuarioPasswordFixtureConnection;
        DB::extend('usuarios_fixture', fn () => $this->fixture);
        DB::purge('usuarios_fixture');
        $this->withoutMiddleware(RegistrarAuditoria::class);
        Mail::fake();
    }

    public function test_no_administradores_no_pueden_consultar_crear_ni_restablecer_por_http(): void
    {
        foreach ([['Supervisor', 'web'], ['Operador de producción', 'web'], ['Administrador', 'api']] as [$role, $guard]) {
            $this->actingAs($this->actor($role, $guard));
            $before = $this->fixture->queries;
            $this->getJson('/usuarios')->assertForbidden();
            $this->postJson('/usuarios', [])->assertForbidden();
            $this->patchJson('/usuarios/42/password')->assertForbidden();
            self::assertSame($before, $this->fixture->queries, 'El rechazo debe preceder al acceso a datos.');
        }
    }

    public function test_invitado_no_puede_crear_ni_restablecer(): void
    {
        $this->getJson('/usuarios')->assertUnauthorized();
        $this->postJson('/usuarios')->assertUnauthorized();
        $this->patchJson('/usuarios/42/password')->assertUnauthorized();
        self::assertSame(0, $this->fixture->queries);
    }

    public function test_creacion_guarda_hash_de_la_misma_temporal_y_no_envia_a_log(): void
    {
        $this->actingAs($this->actor());
        $password = 'TemporalSintetica2026';
        $response = $this->postJson('/usuarios', $this->payload($password));
        $response->assertSuccessful()->assertJsonPath('temporary_password', $password)
            ->assertJsonPath('mail_sent', false);
        $row = $this->fixture->users[$response->json('user.id')];
        self::assertTrue(Hash::check($password, $row['password']));
        self::assertNotSame($password, $row['password']);
        self::assertArrayNotHasKey('temporary_password', $row);
        self::assertSame(1, $this->fixture->transactionCalls);
        self::assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        self::assertFalse(session()->has('temporary_password'));
        Mail::assertNothingSent();
    }

    public function test_validacion_rechaza_temporal_corta_rol_inexistente_y_email_duplicado(): void
    {
        $this->actingAs($this->actor());
        $payload = $this->payload('corta');
        $payload['role'] = 'Rol inexistente';
        $payload['email'] = 'existente@example.test';
        $this->postJson('/usuarios', $payload)->assertUnprocessable()
            ->assertJsonValidationErrors(['password', 'role', 'email']);
        self::assertCount(1, $this->fixture->users);
        self::assertSame(0, $this->fixture->transactionCalls);
    }

    public function test_restablecer_cambia_hash_y_token_sin_almacenar_temporal(): void
    {
        $oldHash = $this->fixture->users[42]['password'];
        $this->actingAs($this->actor());
        $response = $this->patchJson('/usuarios/42/password');
        $response->assertSuccessful()->assertJsonPath('user.id', 42);
        $password = $response->json('temporary_password');
        self::assertIsString($password);
        self::assertGreaterThanOrEqual(16, strlen($password));
        self::assertNotSame($oldHash, $this->fixture->users[42]['password']);
        self::assertTrue(Hash::check($password, $this->fixture->users[42]['password']));
        self::assertNotSame('token-anterior', $this->fixture->users[42]['remember_token']);
        self::assertArrayNotHasKey('temporary_password', $this->fixture->users[42]);
        self::assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        self::assertFalse(session()->has('temporary_password'));
        Mail::assertNothingSent();
    }

    public function test_restablecer_usuario_ausente_devuelve_404_sin_cambios(): void
    {
        $this->actingAs($this->actor());
        $before = $this->fixture->users;
        $this->patchJson('/usuarios/999/password')->assertNotFound();
        self::assertSame($before, $this->fixture->users);
    }

    public function test_creacion_smtp_solo_usa_mail_fake_y_la_temporal_correcta(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'smtp.example.test', 'mail.from.address' => 'admin@example.test']);
        $this->actingAs($this->actor());
        $password = 'TemporalSintetica2026';
        $this->postJson('/usuarios', $this->payload($password))->assertSuccessful()
            ->assertJsonPath('mail_sent', true);
        Mail::assertSent(NuevoUsuarioMail::class, fn ($mail) =>
            $mail->passwordTemporal === $password && $mail->hasTo('nueva@example.test'));
    }

    public function test_fallo_al_asignar_rol_revierte_creacion_y_no_revela_temporal(): void
    {
        $this->actingAs($this->actor());
        $this->fixture->failRoleInsert = true;
        $before = $this->fixture->users;
        $this->postJson('/usuarios', $this->payload('TemporalSintetica2026'))
            ->assertStatus(500)->assertJsonMissingPath('temporary_password')
            ->assertDontSee('TemporalSintetica2026');
        self::assertSame($before, $this->fixture->users);
        Mail::assertNothingSent();
    }

    public function test_fallo_smtp_no_expone_detalles_ni_pierde_la_cuenta_creada(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'smtp.example.test',
            'mail.from.address' => 'admin@example.test']);
        Mail::shouldReceive('mailer')->once()->with('smtp')
            ->andThrow(new \RuntimeException('Detalle SMTP sintético reservado'));
        $this->actingAs($this->actor());
        $response = $this->postJson('/usuarios', $this->payload('TemporalSintetica2026'));
        $response->assertSuccessful()->assertJsonPath('mail_sent', false)
            ->assertDontSee('Detalle SMTP sintético reservado');
        self::assertTrue(Hash::check('TemporalSintetica2026',
            $this->fixture->users[$response->json('user.id')]['password']));
    }

    public function test_fallo_de_guardado_revierte_reset_y_no_revela_temporal(): void
    {
        $this->actingAs($this->actor());
        $this->fixture->failUpdate = true;
        $before = $this->fixture->users;
        $response = $this->patchJson('/usuarios/42/password');
        $response->assertStatus(500)->assertJsonMissingPath('temporary_password');
        self::assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        self::assertSame($before, $this->fixture->users);
        Mail::assertNothingSent();
    }

    public function test_reset_limita_solicitudes_y_no_consulta_datos_tras_el_limite(): void
    {
        $this->actingAs($this->actor());
        for ($i = 0; $i < 6; $i++) $this->patchJson('/usuarios/42/password')->assertSuccessful();
        $queries = $this->fixture->queries;
        $this->patchJson('/usuarios/42/password')->assertStatus(429);
        self::assertSame($queries, $this->fixture->queries);
    }

    private function payload(string $password): array
    {
        return ['name' => 'Cuenta sintética', 'email' => 'nueva@example.test',
            'role' => 'Supervisor', 'password' => $password];
    }

    private function actor(string $name = 'Administrador', string $guard = 'web'): User
    {
        $user = new User;
        $user->id = 1;
        $user->name = 'Administrador sintético';
        $user->setRelation('roles', new Collection([new Role(['id' => 1, 'name' => $name, 'guard_name' => $guard])]));
        $user->setRelation('permissions', new Collection);
        return $user;
    }
}

/** Almacén sintético: ninguna operación puede obtener un PDO o abrir un socket. */
final class UsuarioPasswordFixtureConnection extends MySqlConnection
{
    public array $users;
    public array $pivots = [];
    public int $queries = 0;
    public int $transactionCalls = 0;
    public int $lastId = 42;
    public bool $failRoleInsert = false;
    public bool $failUpdate = false;

    public function __construct()
    {
        parent::__construct(null, 'fixture_sin_pdo', '', ['driver' => 'mysql']);
        $this->users = [42 => ['id' => 42, 'name' => 'Existente sintético',
            'email' => 'existente@example.test', 'password' => Hash::make('AnteriorSintetica2026'),
            'remember_token' => 'token-anterior']];
        $this->setPostProcessor(new class extends MySqlProcessor {
            public function processInsertGetId(Builder $query, $sql, $values, $sequence = null)
            {
                $query->getConnection()->insert($sql, $values);
                return $query->getConnection()->lastId;
            }
        });
    }

    public function getPdo(): never
    {
        throw new \LogicException('Prohibida toda conexión PDO en esta prueba.');
    }

    public function transaction(Closure $callback, $attempts = 1)
    {
        $snapshot = [$this->users, $this->pivots];
        $this->transactionCalls++;
        try { return $callback($this); }
        catch (\Throwable $error) { [$this->users, $this->pivots] = $snapshot; throw $error; }
    }

    public function select($query, $bindings = [], $useReadPdo = true)
    {
        $this->queries++;
        if (str_contains($query, 'count(*)')) {
            if (str_contains($query, '`users`')) {
                return [(object) ['aggregate' => count(array_filter($this->users, fn ($u) => $u['email'] === ($bindings[0] ?? null)))]];
            }
            if (str_contains($query, '`roles`')) {
                return [(object) ['aggregate' => in_array('Supervisor', $bindings, true) && in_array('web', $bindings, true) ? 1 : 0]];
            }
        }
        if (str_contains($query, '`users`')) {
            $row = $this->users[(int) ($bindings[0] ?? 0)] ?? null;
            return $row ? [(object) $row] : [];
        }
        if (str_contains($query, '`roles`')) {
            if (str_contains($query, 'join')) {
                $id = (int) ($bindings[0] ?? 0);
                return isset($this->pivots[$id]) ? [(object) ['id' => 2, 'name' => 'Supervisor', 'guard_name' => 'web',
                    'pivot_model_id' => $id, 'pivot_role_id' => 2, 'pivot_model_type' => User::class]] : [];
            }
            return [(object) ['id' => 2, 'name' => 'Supervisor', 'guard_name' => 'web']];
        }
        if (str_contains($query, '`model_has_roles`')) return [];
        throw new \LogicException('Consulta no prevista en el almacén sintético.');
    }

    public function insert($query, $bindings = [], $sequence = null)
    {
        $this->queries++;
        preg_match('/insert into `([^`]+)` \(([^)]+)\)/', $query, $parts);
        $columns = array_map(fn ($name) => trim($name, ' `'), explode(',', $parts[2] ?? ''));
        $row = array_combine($columns, $bindings);
        if (($parts[1] ?? '') === 'users') {
            $id = ++$this->lastId;
            $this->users[$id] = ['id' => $id] + $row;
            return true;
        }
        if (($parts[1] ?? '') === 'model_has_roles') {
            if ($this->failRoleInsert) throw new \RuntimeException('Fallo sintético de asignación.');
            $this->pivots[$row['model_id']] = $row['role_id'];
            return true;
        }
        throw new \LogicException('Inserción no prevista en el almacén sintético.');
    }

    public function update($query, $bindings = [])
    {
        $this->queries++;
        if ($this->failUpdate) throw new \RuntimeException('Fallo sintético de guardado.');
        if (!str_starts_with($query, 'update `users`')) throw new \LogicException('Actualización no prevista.');
        preg_match_all('/`([^`]+)` = \?/', substr($query, 0, strpos($query, ' where ')), $matches);
        $id = (int) $bindings[array_key_last($bindings)];
        foreach ($matches[1] as $i => $column) $this->users[$id][$column] = $bindings[$i];
        return 1;
    }
}
