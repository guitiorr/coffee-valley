@extends('layouts.app')

@section('content')
<div>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title') <span style="color: red;">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Document File:</label>
            <input type="file" name="document" required>
            @error('document') <span style="color: red;">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Author:</label>
            <input type="text" name="author" value="{{ old('author') }}" required>
            @error('author') <span style="color: red;">{{ $message }}</span> @enderror
        </p>

        <button type="submit">Add Document</button>
    </form>

    <hr>

    @if(count($reports) > 0)
        <table border="1">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Link</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->author }}</td>
                        <td>
                            <a href="{{ asset('storage/documents/' . $report->fileName) }}" target="_blank">[View]</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>There are currently no reports in the library.</p>
    @endif
</div>
@endsection
