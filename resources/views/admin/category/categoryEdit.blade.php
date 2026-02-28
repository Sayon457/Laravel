@extends('admin.layouts.main')

@section('content')

<div class="container mt-4">
    <h4>Edit Category Details</h4>
    <form action="/update-category/{{$category->id}}" method="post">
        @csrf
        <div class="form-group">
            <label for="category_name">Category Name</label>
            <input type="text" name="category_name" id="category_name" value="{{$category->category_name}}" class="form-control">

            <button type="submit" class="btn btn-primary mt-2">Submit</button>
        </div>
    </form>
</div>

@endsection