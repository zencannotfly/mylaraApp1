@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Create Task</h1>
        <a href="{{ route('tasks.index')}}" class="btn btn-primary mb-3">Back to Task List</a>
        <form action="{{ route('tasks.store')}}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date">
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="title" class="form-control @error('title') is-invalid @enderror" " id="title" name="title">
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea type="description" class="form-control @error('description') is-invalid @enderror" " id="description" name="description"></textarea>
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection 