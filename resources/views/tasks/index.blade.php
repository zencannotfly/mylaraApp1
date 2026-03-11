@extends('layouts.app')

@section('content')
	<h1>Task List</h1>
	<a href="{{ route('task.create') }}" class="btn btn-primary mb-3">Add Task</a>
	<table class="table">
		<thead>
			<tr>
				<th>Date</th>
				<th>Title</th>
				<th>Description</th>
				<th>Status</th>
				<th>Action</th>
			</tr>
		</thead>

		<tbody>
			@foreach ($tasks as $task)
			<tr>
				<td>{{ $task->date }}</td>
				<td>{{ $task->title }}</td>
				<td>{{ $task->description }}</td>
				<td>{{ $task->is_completed ? 'Completed' : 'Pending' }}</td>
				<td>
					<a href="{{ route('tasks.edit', $task->id)}}" class="btn btn-sm btn-primary">Edit</a>
					<form action="{{route ('tasks.destroy', $task->id)}} method="POST"  style="display: inline;">


				</td>
	</table>