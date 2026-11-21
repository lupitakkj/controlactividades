<x-app-layout>
    @if(auth()->user()?->hasRole('Administrador', 'web'))
    <div id="usuariosGestion" class="p-4 sm:p-6 space-y-6">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <h1 class="text-3xl font-bold text-white">Usuarios</h1>
            <a href="{{ url('/dashboard') }}" class="bg-blue-600 text-white px-4 py-3 rounded-lg">Volver</a>
        </div>

        <div id="usuariosMensaje" class="hidden rounded-lg p-4" role="status" aria-live="polite"></div>
        <div id="usuariosErrores" class="hidden rounded-lg bg-red-50 text-red-800 p-4" role="alert"></div>

        <section id="resultadoCredencial" class="hidden bg-blue-50 border border-blue-200 rounded-2xl p-5" aria-labelledby="tituloCredencial">
            <h2 id="tituloCredencial" class="text-lg font-bold text-slate-900">Contraseña temporal guardada</h2>
            <p id="usuarioCredencial" class="text-sm text-slate-700 mt-1"></p>
            <p class="text-sm text-slate-600 mt-2">Entrega esta contraseña por un canal seguro. Al salir o recargar, dejará de mostrarse aquí. No se puede consultar la contraseña anterior.</p>
            <label for="passwordResultado" class="block font-medium mt-4">Nueva contraseña temporal</label>
            <div class="usr-password-controls mt-2">
                <input id="passwordResultado" type="password" readonly autocomplete="off" spellcheck="false" class="border rounded-lg p-3 bg-white font-mono min-w-0" aria-describedby="ayudaResultado">
                <button type="button" class="usr-button border rounded-lg bg-white" data-toggle-password="passwordResultado" aria-controls="passwordResultado" aria-pressed="false">Mostrar</button>
                <button type="button" class="usr-button border rounded-lg bg-white" id="copiarResultado">Copiar</button>
                <button type="button" class="usr-button border rounded-lg bg-white" id="ocultarResultado">Cerrar</button>
            </div>
            <p id="ayudaResultado" class="text-xs text-slate-600 mt-2">Solo Administrador puede generar o restablecer estas credenciales.</p>
        </section>

        <section class="bg-white rounded-2xl shadow p-5 sm:p-6" aria-labelledby="tituloCrearUsuario">
            <h2 id="tituloCrearUsuario" class="text-xl font-bold mb-4">Crear usuario</h2>
            <form id="crearUsuarioForm" method="POST" action="{{ route('usuarios.store') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="usuarioNombre" class="block font-medium mb-2">Nombre</label>
                        <input id="usuarioNombre" type="text" name="name" required maxlength="255" autocomplete="name" class="border rounded-lg p-3 w-full">
                    </div>
                    <div>
                        <label for="usuarioCorreo" class="block font-medium mb-2">Correo</label>
                        <input id="usuarioCorreo" type="email" name="email" required maxlength="255" autocomplete="off" class="border rounded-lg p-3 w-full">
                    </div>
                    <div>
                        <label for="passwordInput" class="block font-medium mb-2">Contraseña temporal</label>
                        <div class="usr-password-controls">
                            <input id="passwordInput" type="password" name="password" readonly required minlength="12" maxlength="64" autocomplete="new-password" spellcheck="false" class="border rounded-lg p-3 bg-slate-50 font-mono min-w-0" aria-describedby="ayudaPassword">
                            <button type="button" class="usr-button border rounded-lg bg-white" data-toggle-password="passwordInput" aria-controls="passwordInput" aria-pressed="false">Mostrar</button>
                            <button type="button" id="generarPassword" class="usr-button bg-blue-600 text-white rounded-lg" data-write>Generar</button>
                        </div>
                        <p id="ayudaPassword" class="text-xs text-slate-600 mt-2">Se guardará exactamente esta contraseña. Después de crear la cuenta podrás copiarla.</p>
                    </div>
                    <div>
                        <label for="usuarioRol" class="block font-medium mb-2">Rol</label>
                        <select id="usuarioRol" name="role" required class="border rounded-lg p-3 w-full">
                            <option value="">Selecciona un rol</option>
                            @foreach($roles as $rol)
                            <option value="{{ $rol->name }}">{{ $rol->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" id="crearUsuarioBoton" class="usr-button mt-4 bg-green-700 text-white rounded-lg" data-write>Crear usuario</button>
            </form>
        </section>

        <section class="bg-white rounded-2xl shadow overflow-hidden" aria-labelledby="tituloListaUsuarios">
            <div class="p-5 border-b">
                <h2 id="tituloListaUsuarios" class="text-xl font-bold">Usuarios registrados</h2>
                <p class="text-sm text-slate-600 mt-1">Restablecer genera una contraseña nueva e invalida la anterior. No muestra contraseñas existentes.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tablaUsuarios">
                    <thead class="bg-slate-100"><tr>
                        <th scope="col" class="p-4">Nombre</th>
                        <th scope="col" class="p-4">Correo</th>
                        <th scope="col" class="p-4">Rol</th>
                        <th scope="col" class="p-4">Acciones</th>
                    </tr></thead>
                    <tbody id="usuariosLista">
                        @foreach($usuarios as $usuario)
                        <tr class="border-t" data-user-id="{{ $usuario->id }}">
                            <td class="p-4">{{ $usuario->name }}</td>
                            <td class="p-4">{{ $usuario->email }}</td>
                            <td class="p-4">{{ $usuario->getRoleNames()->first() }}</td>
                            <td class="p-4"><button type="button" class="usr-button border border-amber-300 bg-amber-50 text-amber-900 rounded-lg usr-reset" data-write data-url="{{ route('usuarios.password.reset', ['usuario' => $usuario->id]) }}" data-user-name="{{ $usuario->name }}" data-user-email="{{ $usuario->email }}">Restablecer contraseña</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <style>
        #usuariosGestion { color: #0f172a; }
        #usuariosGestion .usr-button { min-height: 44px; padding: 10px 14px; font-size: 14px; }
        #usuariosGestion .usr-password-controls { display: flex; gap: 8px; flex-wrap: wrap; }
        #usuariosGestion .usr-password-controls input { flex: 1 1 160px; width: 100%; }
        #usuariosGestion button:disabled { opacity: .55; cursor: wait; }
        #usuariosGestion :is(input, select, button):focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
        #tablaUsuarios { min-width: 650px; }
        @media (max-width: 640px) { #usuariosGestion :is(input, select) { min-height: 44px; font-size: 16px; } }
    </style>
    <script>
        (() => {
            const root = document.getElementById('usuariosGestion');
            if (!root) return;
            const form = document.getElementById('crearUsuarioForm');
            const passwordInput = document.getElementById('passwordInput');
            const panel = document.getElementById('resultadoCredencial');
            const passwordResultado = document.getElementById('passwordResultado');
            const mensaje = document.getElementById('usuariosMensaje');
            const errores = document.getElementById('usuariosErrores');
            const resetTemplate = @json(route('usuarios.password.reset', ['usuario' => 'USUARIO_ID']));
            let busy = false;

            function ocultarCredencial() {
                passwordResultado.value = '';
                passwordResultado.type = 'password';
                document.getElementById('usuarioCredencial').textContent = '';
                panel.classList.add('hidden');
                const toggle = root.querySelector('[data-toggle-password="passwordResultado"]');
                toggle.textContent = 'Mostrar';
                toggle.setAttribute('aria-pressed', 'false');
            }
            function limpiarMensajes() {
                mensaje.textContent = '';
                errores.textContent = '';
                mensaje.classList.add('hidden');
                errores.classList.add('hidden');
            }
            function mostrarMensaje(texto) {
                mensaje.textContent = texto;
                mensaje.className = 'rounded-lg p-4 bg-green-50 text-green-800';
            }
            function mostrarError(texto) {
                errores.textContent = texto;
                errores.classList.remove('hidden');
            }
            function bloquear(value) {
                busy = value;
                root.querySelectorAll('[data-write]').forEach(button => { button.disabled = value; });
            }
            function generarPassword() {
                const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_-';
                const bytes = new Uint8Array(16);
                crypto.getRandomValues(bytes);
                passwordInput.value = Array.from(bytes, byte => caracteres[byte & 63]).join('');
                passwordInput.type = 'password';
                const toggle = root.querySelector('[data-toggle-password="passwordInput"]');
                toggle.textContent = 'Mostrar';
                toggle.setAttribute('aria-pressed', 'false');
            }
            function mostrarCredencial(data) {
                passwordResultado.value = data.temporary_password;
                passwordResultado.type = 'password';
                document.getElementById('usuarioCredencial').textContent = data.user.name + ' — ' + data.user.email;
                panel.classList.remove('hidden');
                passwordResultado.focus();
            }
            async function solicitar(url, method, body) {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                if (!token) throw new Error('No se encontró el token de seguridad. Recarga la página.');
                const response = await fetch(url, {
                    method,
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify(body)
                });
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    if (response.status === 422) throw new Error(Object.values(data.errors || {}).flat().join(' ') || 'Revisa los datos del formulario.');
                    if (response.status === 403) throw new Error('Solo Administrador puede realizar esta operación.');
                    if (response.status === 401 || response.status === 419) throw new Error('La sesión expiró. Inicia sesión y vuelve a intentarlo.');
                    if (response.status === 429) throw new Error('Hay demasiados intentos. Espera un momento antes de volver a intentarlo.');
                    throw new Error('No se pudo confirmar la operación. Revisa la lista antes de volver a intentarlo.');
                }
                if (!data.user || typeof data.temporary_password !== 'string') throw new Error('La respuesta no se pudo confirmar. Revisa la lista antes de volver a intentarlo.');
                return data;
            }
            function agregarUsuario(user) {
                const fila = document.createElement('tr');
                fila.className = 'border-t';
                fila.dataset.userId = String(user.id);
                [user.name, user.email, user.role || ''].forEach(value => {
                    const celda = document.createElement('td');
                    celda.className = 'p-4';
                    celda.textContent = value;
                    fila.appendChild(celda);
                });
                const celda = document.createElement('td');
                celda.className = 'p-4';
                const boton = document.createElement('button');
                boton.type = 'button';
                boton.className = 'usr-button border border-amber-300 bg-amber-50 text-amber-900 rounded-lg usr-reset';
                boton.dataset.write = '';
                boton.dataset.url = resetTemplate.replace('USUARIO_ID', encodeURIComponent(String(user.id)));
                boton.dataset.userName = user.name;
                boton.dataset.userEmail = user.email;
                boton.textContent = 'Restablecer contraseña';
                boton.disabled = busy;
                celda.appendChild(boton);
                fila.appendChild(celda);
                document.getElementById('usuariosLista').appendChild(fila);
            }
            root.querySelectorAll('[data-toggle-password]').forEach(button => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.togglePassword);
                    const mostrar = input.type === 'password';
                    input.type = mostrar ? 'text' : 'password';
                    button.textContent = mostrar ? 'Ocultar' : 'Mostrar';
                    button.setAttribute('aria-pressed', String(mostrar));
                });
            });
            document.getElementById('generarPassword').addEventListener('click', () => {
                if (busy) return;
                ocultarCredencial();
                limpiarMensajes();
                generarPassword();
            });
            document.getElementById('ocultarResultado').addEventListener('click', ocultarCredencial);
            document.getElementById('copiarResultado').addEventListener('click', async () => {
                if (!passwordResultado.value) return;
                try {
                    await navigator.clipboard.writeText(passwordResultado.value);
                    mostrarMensaje('Contraseña temporal copiada. Entrégala por un canal seguro.');
                } catch (_) {
                    mostrarError('No se pudo copiar. Pulsa Mostrar para copiarla manualmente.');
                }
            });
            form.addEventListener('submit', async event => {
                event.preventDefault();
                if (busy || !form.reportValidity()) return;
                ocultarCredencial();
                limpiarMensajes();
                const payload = Object.fromEntries(new FormData(form).entries());
                bloquear(true);
                try {
                    const data = await solicitar(form.action, 'POST', payload);
                    agregarUsuario(data.user);
                    form.reset();
                    generarPassword();
                    mostrarCredencial(data);
                    mostrarMensaje(data.message + (data.mail_sent ? '' : ' Correo no enviado; entrega la contraseña temporal de forma segura.'));
                } catch (error) {
                    mostrarError(error instanceof TypeError ? 'No se pudo confirmar la operación por un problema de conexión. Revisa la lista antes de reintentar.' : error.message);
                } finally { bloquear(false); }
            });
            document.getElementById('usuariosLista').addEventListener('click', async event => {
                const boton = event.target.closest('.usr-reset');
                if (!boton || busy) return;
                ocultarCredencial();
                limpiarMensajes();
                const confirma = window.confirm('¿Restablecer la contraseña de ' + boton.dataset.userName + ' (' + boton.dataset.userEmail + ')? La contraseña anterior dejará de funcionar. Las sesiones activas podrían continuar abiertas.');
                if (!confirma) return;
                bloquear(true);
                try {
                    const data = await solicitar(boton.dataset.url, 'PATCH', {});
                    mostrarCredencial(data);
                    mostrarMensaje(data.message);
                } catch (error) {
                    mostrarError(error instanceof TypeError ? 'No se pudo confirmar la operación por un problema de conexión. No reintentes sin comprobar su resultado.' : error.message);
                } finally { bloquear(false); }
            });
            window.addEventListener('pagehide', () => {
                ocultarCredencial();
                passwordInput.value = '';
            });
            window.addEventListener('pageshow', event => {
                if (event.persisted) {
                    ocultarCredencial();
                    generarPassword();
                    bloquear(false);
                }
            });
            generarPassword();
        })();
    </script>
    @else
    <div class="p-6 text-white" role="alert">Solo Administrador puede gestionar credenciales de usuarios.</div>
    @endif
</x-app-layout>
