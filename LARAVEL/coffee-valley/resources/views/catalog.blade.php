@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Bean Catalog</h2>

    @php
        function sortUrl($column) {
            $currentSort = request('sort', 'name');
            $currentDir = request('direction', 'asc');

            $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';

            return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $newDir]);
        }

        function sortIndicator($column) {
            if (request('sort', 'name') === $column) {
                return request('direction', 'asc') === 'asc'
                    ? '<i class="bi bi-caret-up-fill ms-1"></i>'
                    : '<i class="bi bi-caret-down-fill ms-1"></i>';
            }
            return '';
        }
    @endphp

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 20%;">
                        <a href="{{ sortUrl('name') }}" class="text-white text-decoration-none d-block">
                            Bean {!! sortIndicator('name') !!}
                        </a>
                    </th>
                    <th scope="col" style="width: 65%;">Description</th>
                    <th scope="col" style="width: 15%;">
                        <a href="{{ sortUrl('price') }}" class="text-white text-decoration-none d-block">
                            Price/Unit {!! sortIndicator('price') !!}
                        </a>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($beans as $bean)
                    <tr>
                        <td class="fw-bold">{{ $bean->name }}</td>
                        <td>{{ $bean->description }}</td>
                        <td>${{ number_format($bean->price, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">No beans found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($beans->hasPages())
        <div class="d-flex flex-column justify-content-center mt-3">
            {{ $beans->links() }}
        </div>
    @endif
</div>
@endsection
