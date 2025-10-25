<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $product->name }} - Product Details</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>{{ $product->name }}</h1>
        <p class="mb-3">{{ $product->details }}</p>
        @if($product->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-thumbnail" 
                     style="max-width: 300px; height: auto;">
            </div>
        @else
            <div class="mb-3 text-muted">
                <i class="fas fa-image fa-5x"></i>
                <p>No image available</p>
            </div>
        @endif
        <p class="mb-3">
            <span class="fw-bold">Status:</span>
            <span class="badge bg-{{ $product->status ? 'success' : 'secondary' }}">
                {{ $product->status ? 'Active' : 'Inactive' }}
            </span>
        </p>
        <div class="mt-4">
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" id="deleteForm">
                @csrf
                @method('DELETE')
                <button type="button" onclick="confirmDelete()" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            </script>
        @endif

        <script>
            function confirmDelete() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('deleteForm').submit();
                    }
                });
            }
        </script>
    </div>
</body>
</html>
