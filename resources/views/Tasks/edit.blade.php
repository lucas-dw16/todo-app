@extends('layouts.app')

@section('title', 'Bewerk taak')

@section('content')
<h2 class="text-2xl font-bold mb-4">Bewerk taak</h2>

<form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')
    <div>
        <label class="block font-medium">Titel</label>
        <input type="text" name="title" value="{{ $task->title }}" class="w-full border rounded p-2" required>
    </div>
    <div>
        <label class="block font-medium">Beschrijving</label>
        <textarea name="description" class="w-full border rounded p-2">{{ $task->description }}</textarea>
    </div>
    <div>
        <label class="inline-flex items-center">
            <input type="checkbox" name="is_done" value="1" @if($task->is_done) checked @endif class="mr-2">
            Voltooid
        </label>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Opslaan</button>
</form>
@endsection
