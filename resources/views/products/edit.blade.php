@extends("layouts.app")
@section("content")


    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Edit</h4>
        </div>

        <div class="card-body">
            <a href="{{ route('products.index') }}" class="btn btn-success btn-sm mb-3">Back</a>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mt-2">
                    <label for="name">Name</label>
                    <input 
                        type="text"
                        name="name"
                        class="form-control"
                        id="name"
                        value="{{ $product->name }}"
                    >
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-2">
                    <label for="detail">Detail</label>
                    <textarea
                        name="detail"
                        id="detail"
                        class="form-control"
                    >{{ $product->detail }}</textarea>

                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-2">
                    <button class="btn btn-success btn-sm">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
