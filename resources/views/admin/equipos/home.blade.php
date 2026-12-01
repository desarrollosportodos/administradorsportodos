@extends("theme.lte.layout")

@section('titulo')
Equipos
@endsection

@section('contenido')
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon"><i class="pe-7s-users icon-gradient bg-night-fade"></i></div>
                <h1 class="titulo-general">Equipos</h1>
            </div>
        </div>
    </div>

    @if(session('mensaje'))
        <div class="alert alert-success">{{ session('mensaje') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <p class="text-muted">Selecciona el usuario que será dueño de cada equipo.</p>
            <table id="listtable" class="mb-0 table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Equipo</th>
                        <th>Dueño actual</th>
                        <th style="width: 360px">Nuevo dueño</th>
                        <th style="width: 110px"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (($listado ?? []) as $equipo)
                        @php($duenoActual = $equipo['dueno_id'] ?? null)
                        <tr>
                            <td>{{ $equipo['equipo_id'] ?? '' }}</td>
                            <td>{{ $equipo['nombre'] ?? 'Sin nombre' }}</td>
                            <td>
                                @if(!empty($equipo['creator']))
                                    {{ trim(($equipo['creator']['user_names'] ?? '').' '.($equipo['creator']['user_lastnames'] ?? '')) }}
                                    <small class="d-block text-muted">{{ $equipo['creator']['user_email'] ?? '' }}</small>
                                @else
                                    Sin dueño
                                @endif
                            </td>
                            <td>
                                <form id="owner-form-{{ $equipo['equipo_id'] ?? 0 }}" action="{{ route('equipos-cambiar-dueno', ['id' => $equipo['equipo_id'] ?? 0]) }}" method="POST">
                                    @csrf
                                    <select name="user_id" class="form-control" required>
                                        <option value="">Seleccionar usuario</option>
                                        @foreach (($usuarios ?? []) as $usuario)
                                            @php($usuarioId = $usuario['user_id'] ?? null)
                                            <option value="{{ $usuarioId }}" {{ (string) $usuarioId === (string) $duenoActual ? 'selected' : '' }}>
                                                {{ trim(($usuario['user_names'] ?? '').' '.($usuario['user_lastnames'] ?? '')) }} — {{ $usuario['user_email'] ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-center align-middle">
                                <button type="submit" form="owner-form-{{ $equipo['equipo_id'] ?? 0 }}" class="btn btn-sm btn-primary" onclick="return confirm('¿Confirmas cambiar el dueño de este equipo?')">
                                    Guardar
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        $(function () {
            $('#listtable').DataTable();
        });
    </script>
@endsection
