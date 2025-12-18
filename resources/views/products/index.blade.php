@extends("layouts.app")
@section("content")


        <div class="card mt-5">
            <div class="card-header">
                <h4>Product List</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <a href={{ route('products.create') }} class="btn btn-success btn-sm mb-3">Create Product</a>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr class="text-center">
                            <th>ID</th>
                             <th>Name</th>
                            <th>Detail</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="text-center">
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td class="text-start">{{ $product->detail }}</td>
                                <td class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="btn btn-primary btn-sm">View</a>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="btn btn-info btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>




@endsection
