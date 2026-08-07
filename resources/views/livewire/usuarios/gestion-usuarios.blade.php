{{-- resources/views/livewire/usuarios/gestion-usuarios.blade.php --}}
<div>
    @if (session('mensaje'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="ti ti-circle-check"></i>
            <div>{{ session('mensaje') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        {{-- Encabezado --}}
        <div class="card-header bg-white border-0 pt-4 pb-3 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="mb-1 fw-bold" style="color: #7a0000;">
                        <i class="ti ti-users"></i> Gestión de Usuarios
                    </h4>
                    <p class="text-muted small mb-0">
                        {{ $usuarios->total() }} {{ Str::plural('usuario', $usuarios->total()) }} registrados
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <div class="input-group" style="max-width: 280px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="ti ti-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.400ms="search"
                               class="form-control border-start-0 ps-0"
                               placeholder="Buscar por nombre o correo...">
                    </div>

                    <button wire:click="crear" class="btn text-white d-flex align-items-center gap-1"
                            style="background-color: #7a0000;">
                        <i class="ti ti-plus"></i> Nuevo Usuario
                    </button>
                </div>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-4">Usuario</th>
                            <th>Correo</th>
                            <th class="text-center">Verificado</th>
                            <th>Creado</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="ps-4" data-label="Nombre">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-flex align-items-center justify-content-center rounded-circle text-white fw-bold flex-shrink-0"
                                             style="width: 34px; height: 34px; background-color: #7a0000; font-size: 0.8rem;">
                                            {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-medium">{{ $usuario->name }}</span>
                                    </div>
                                </td>
                                <td data-label="Correo" class="text-muted">{{ $usuario->email }}</td>
                                <td data-label="Verificado" class="text-center">
                                    @if ($usuario->email_verified_at)
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                            <i class="ti ti-check"></i> Sí
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            No
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Creado" class="text-muted small">
                                    {{ $usuario->created_at->format('d/m/Y') }}
                                </td>
                                <td data-label="Acciones" class="text-end pe-4">
                                    <button wire:click="editar({{ $usuario->id }})"
                                            class="btn btn-sm btn-outline-secondary border-0" title="Editar">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button wire:click="eliminar({{ $usuario->id }})"
                                            wire:confirm="¿Seguro que deseas eliminar este usuario?"
                                            class="btn btn-sm btn-outline-danger border-0" title="Eliminar">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="ti ti-users-group text-muted" style="font-size: 2.5rem; opacity: 0.4;"></i>
                                    <p class="text-muted mb-0 mt-2">No se encontraron usuarios.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($usuarios->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $usuarios->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Crear/Editar --}}
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white border-0" style="background-color: #7a0000;">
                        <h5 class="modal-title">
                            <i class="ti ti-user-{{ $editingId ? 'edit' : 'plus' }}"></i>
                            {{ $editingId ? 'Editar Usuario' : 'Nuevo Usuario' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="cerrarModal"></button>
                    </div>

                    <form wire:submit="guardar">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase">Nombre</label>
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase">Correo</label>
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-1">
                                <label class="form-label small text-muted text-uppercase">
                                    Contraseña
                                    @if ($editingId) <span class="text-muted fw-normal text-lowercase">(dejar en blanco para no cambiar)</span> @endif
                                </label>
                                <input type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary" wire:click="cerrarModal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn text-white" style="background-color: #7a0000;">
                                <span wire:loading.remove wire:target="guardar">Guardar</span>
                                <span wire:loading wire:target="guardar">
                                    <span class="spinner-border spinner-border-sm"></span> Guardando...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>