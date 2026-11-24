@extends("app")

@section("content")

<h1> photos </h1>

<ul>
@foreach ($photos as $photo)
    <li>{{ $photo->titre }}</li>
@endforeach
</ul>



@endsection