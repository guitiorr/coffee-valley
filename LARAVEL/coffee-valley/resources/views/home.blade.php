@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            @if($beanOfTheDay)
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-1">Bean of the Day</h6>
                    <span class="text-dark">{{ $beanOfTheDay->name }}</span>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-1">Sale Price</h6>
                    <span class="text-dark">${{ number_format($beanOfTheDay->price, 2) }}</span>
                </div>

                <div class="mb-2">
                    <h6 class="fw-bold text-dark mb-1">Description</h6>
                    <p class="text-dark mb-0">{{ $beanOfTheDay->description }}</p>
                </div>
            @else
                <p class="text-muted mb-0">No Daily Bean is available at this time.</p>
            @endif

        </div>
    </div>
@endsection
