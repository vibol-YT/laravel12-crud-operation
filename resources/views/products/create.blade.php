@extends("layouts.app")
@section("content")

    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Create</h4>
        </div>

        <div class="card-body">
            <a href="{{ route('products.index') }}" class="btn btn-success btn-sm mb-3">Back</a>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mt-2">
                     <label for="name">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        id="name"
                        value="{{ old('name') }}"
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
                    >{{ old('detail') }}</textarea>

                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-2">
                    <button class="btn btn-success btn-sm">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
