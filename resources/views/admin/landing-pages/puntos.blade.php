@extends('theme.lte.layout')

@section('titulo') Puntos de {{ $landing['name'] ?? 'landing' }} @endsection

@section('contenido')
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon"><i class="pe-7s-map-2 icon-gradient bg-night-fade"></i></div>
                <h1 class="titulo-general">Puntos de encuentro: {{ $landing['name'] ?? '' }}</h1>
            </div>
        </div>
    </div>

    @if(session('mensaje')) <div class="alert alert-success">{{ session('mensaje') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="card">
        <div class="card-body">
            <p class="text-muted">Marca los puntos que estarán disponibles para esta landing. Un mismo punto puede pertenecer a varias landings.</p>
            <form method="POST" action="{{ route('landing-pages-puntos-actualizar', ['id' => $landing['id']]) }}">
                @csrf
                <table id="landing-points-table" class="mb-0 table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width: 70px">Usar</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Landing actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($puntos as $punto)
                            <tr>
                                <td class="text-center align-middle">
                                    <input type="checkbox" name="point_ids[]" value="{{ $punto['id'] }}" @if(in_array((int) $landing['id'], array_map('intval', $punto['landing_ids'] ?? []), true)) checked @endif>
                                </td>
                                <td>{{ $punto['nombre'] ?? 'Sin nombre' }}</td>
                                <td>{{ $punto['direccion'] ?? 'Sin dirección' }}</td>
                                <td>{{ !empty($punto['landing_names']) ? implode(', ', $punto['landing_names']) : 'Sin landing asignada' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No hay puntos de encuentro registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('landing-pages') }}" class="btn btn-light mr-2">Volver</a>
                    <button type="submit" class="btn btn-primary">Guardar puntos</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(function () {
            $('#landing-points-table').DataTable();
        });
    </script>
@endsection
