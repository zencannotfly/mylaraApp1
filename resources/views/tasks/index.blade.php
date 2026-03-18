@extends('layouts.app')

@section('content')
	<div class="row">
		<div class="col-md-12">
			<h1>Task List</h1>
				<a href="{{ route('tasks.create')}}" class="btn btn-primary mb-3">Add Task</a>
				<table class="table">
					<thead>
						<tr>
							<th>Date</th>
							<th>Title</th>
							<th>Description</th>
							<th>Status</th>
							<th>Actions</th>
						</tr>
					</thead>

					<tbody>
						@foreach ($tasks as $task)
						<tr>
							<td>{{ $task->date }}</td>
							<td>{{ $task->title }}</td>
							<td>{{ $task->description }}</td>
							<td>{{ $task->is_completed }}</td>
							<td>
								<a href="#" class="btn btn-sm btn-primary">Edit</a>
								<a href="#" class="btn btn-sm btn-danger">Delete</a>
							</td>
						</tr>
					@endforeach
					</tbody>
			</table>
		</div>
	</div>
@endsection