@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Books <span class="badge bg-secondary fs-5">{{ $total }}</span></h2>
  <a href="{{ route('books.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> New book</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="GET" class="row g-2 mb-3">
      <div class="col">
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by title or author">
        </div>
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">All categories</option>
          @foreach (\App\Models\Book::CATEGORIES as $c)
            <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto"><button class="btn btn-success px-4">Filter</button></div>
      <div class="col-auto"><a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-4">Reset</a></div>
    </form>

    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>ISBN</th><th>Title / Author</th><th>Category</th><th>Year</th><th>Copies</th><th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
      @forelse ($books as $b)
        <tr>
          <td class="text-secondary">{{ $b->isbn }}</td>
          <td>
            <div class="fw-semibold">{{ $b->title }}</div>
            <small class="text-secondary">{{ $b->author }}</small>
          </td>
          <td><span class="badge bg-light text-dark border">{{ $b->category }}</span></td>
          <td>{{ $b->year }}</td>
          <td>
            @if ($b->copies > 0)
              <span class="badge bg-success">{{ $b->copies }} {{ $b->copies == 1 ? 'copy' : 'copies' }}</span>
            @else
              <span class="badge bg-danger">No copies</span>
            @endif
          </td>
          <td class="text-end text-nowrap">
            <a href="{{ route('books.show', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
            <a href="{{ route('books.edit', $b) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
            <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                    data-title="{{ $b->title }}" data-action="{{ route('books.destroy', $b) }}"
                    data-bs-toggle="modal" data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">No books found.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer bg-white d-flex justify-content-between align-items-center">
    <small class="text-secondary">
      Showing <b>{{ $books->firstItem() ?? 0 }}</b> to <b>{{ $books->lastItem() ?? 0 }}</b> of <b>{{ $books->total() }}</b> results
    </small>
    {{ $books->links('pagination::bootstrap-5') }}
  </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" id="deleteForm" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Delete book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Delete <b id="deleteTitle"></b>? Its borrowings are deleted too. This cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Delete</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', () => {
    document.getElementById('deleteTitle').textContent = btn.dataset.title;
    document.getElementById('deleteForm').action = btn.dataset.action;
  }));
</script>
@endpush