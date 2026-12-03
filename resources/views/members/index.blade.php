@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Members <span class="badge bg-secondary fs-5">{{ $total }}</span></h2>
  <a href="#" class="btn btn-success"><i class="bi bi-person-plus"></i> New member</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="GET" class="row g-2 mb-3">
      <div class="col">
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or member code">
        </div>
      </div>
      <div class="col-auto"><button class="btn btn-success px-4">Search</button></div>
      <div class="col-auto"><a href="{{ route('members.index') }}" class="btn btn-outline-secondary px-4">Reset</a></div>
    </form>

    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr>
      </thead>
      <tbody>
      @foreach ($members as $m)
        <tr>
          <td class="text-secondary">{{ $m->code }}</td>
          <td class="fw-semibold">{{ $m->name }}</td>
          <td>{{ $m->email ?? '-' }}</td>
          <td>{{ $m->phone ?? '-' }}</td>
          <td>{{ $m->joined_at->format('d M Y') }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection