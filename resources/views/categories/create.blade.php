@extends('base')

@section('content')

<div class="container mx-auto p-4 flex justify-center items-center min-h-screen-minus-nav">

<div class="card shadow">
    
    <h2 class="card-header d-flex justify-content-between align-items-center"> Add New Category</h2>
    <p class="text-gray-500 mb-6">Create a category like "Electronics" or "Beverages".</p>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline font-semibold">Error!</span>
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    {{-- Success Message (In case you redirect here instead of to products.create) --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="card-body">
<form action="{{ route('categories.store') }}" method="POST">
        @csrf

        

        <div class="form-group">
    <label for="name" class="block text-gray-700 font-semibold mb-2">Category Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name') }}"  >
  </div>
<br>
        <div class="flex flex-col space-y-4">
            {{-- Submit Button --}}
            <button type="submit" class="order-btn">
                Save Category
            </button>
            <br>
            <br>
            {{-- Cancel/Back Button --}}
            <a href="{{ route('products.create') }}" class="">
                Back to Add Product
            </a>
        </div>
    </form>
    </div>
    
</div>
</div>
@endsection