@extends("layouts.app")
@section("content")
    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Show</h4>
        </div>

        <div class="card-body">
            <a href="{{ route('products.index') }}" class="btn btn-success btn-sm mb-3">Back</a>

            <div class="mt-4 ">
                <p><strong>Name: </strong>{{ $product->name }}</p>
                <p><strong>Detail: </strong>{{ $product->detail }}</p>
            </div>
        </div>
    </div> 
</div>

@endsection
