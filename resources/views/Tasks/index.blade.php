@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="text-2xl font-bold mb-6">Jouw taken voor deze week</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold">Deze week af</h3>
        <p class="text-2xl">{{ $doneCount ?? 0 }} taken</p>
        <p class="text-green-500">Goed bezig! 🚀</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold">Openstaande taken</h3>
        <p class="text-2xl">{{ $openCount ?? 0 }} taken</p>
        <p>Focus op deze week.</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold">Eindproject voortgang</h3>
        <p class="text-2xl">{{ $progress ?? 0 }}%</p>
        <p>Nog {{ 100 - ($progress ?? 0) }}% te doen.</p>
    </div>
</div>

<div class="space-y-4">
    @foreach($tasks as $task)
        <div class="bg-white p-4 rounded shadow flex justify-between items-center">
            <div>
                <h4 class="font-semibold">{{ $task->title }}</h4>
                <p class="text-gray-600">{{ $task->description }}</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 text-xs rounded bg-gray-200">{{ $task->status ?? 'Todo' }}</span>
                <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-500 hover:underline">Bewerk</a>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500 hover:underline" type="submit">Verwijder</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<a href="{{ route('tasks.create') }}" class="mt-6 inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Nieuwe taak</a>
@endsection
