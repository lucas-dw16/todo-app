@extends('layouts.app')

@section('title', 'Nieuwe taak')

@section('content')
<h2 class="text-2xl font-bold mb-4">Nieuwe taak</h2>

<form action="{{ route('tasks.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
    @csrf
    <div>
        <label class="block font-medium">Titel</label>
        <input type="text" name="title" class="w-full border rounded p-2" required>
    </div>
    <div>
        <label class="block font-medium">Beschrijving</label>
        <textarea name="description" class="w-full border rounded p-2"></textarea>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Opslaan</button>
</form>
@endsection
