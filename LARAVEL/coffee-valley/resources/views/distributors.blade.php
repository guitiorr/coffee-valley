@extends('layouts.app')

@section('content')
<div style="font-family: serif; margin: 20px;">

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <table style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr>
                <th style="padding: 5px 40px 5px 0;">Distributor Name</th>
                <th style="padding: 5px 40px 5px 0;">City</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($distributors as $distributor)
                <tr>
                    <td style="padding: 5px 40px 5px 0;">{{ $distributor->name }}</td>
                    <td style="padding: 5px 40px 5px 0;">{{ $distributor->city }}</td>
                    <td style="padding: 5px 0;">
                        {{-- Changed from route() to url() --}}
                        <a href="{{ url('/distributors/' . $distributor->id . '/edit') }}" style="color: #666; text-decoration: none;">[Edit]</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    {{-- Changed from route() to url() --}}
    <a href="{{ url('/distributors/add') }}" style="color: #666; text-decoration: none;">[Add]</a>
</div>
@endsection
