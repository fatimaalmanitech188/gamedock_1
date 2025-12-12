@extends('layouts.app')

@section('content')
<h1>Add Category</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @include('admin.categories._form')
</form>
@endsection
