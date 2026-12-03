@extends('layout')

@section('content')
<div class="card shadow-sm col-lg-6 mx-auto">
  <div class="card-body">
    <h4>{{ $book->title }}</h4>
    <p class="text-secondary">{{ $book->author }}</p>
    <ul class="list-unstyled mb-3">
      <li><b>ISBN:</b> {{ $book->isbn }}</li>
      <li><b>Category:</b> {{ $book->category }}</li>
      <li><b>Year:</b> {{ $book->year }}</li>
      <li><b>Copies:</b> {{ $book->copies }}</li>
      <li><b>Shelf:</b> {{ $book->shelf ?? '-' }}</li>
    </ul>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection