@extends('layouts.app')

@section('content')
<h1>Edit Category</h1>

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @method('PUT')
    @include('admin.categories._form')
</form>
@endsection
