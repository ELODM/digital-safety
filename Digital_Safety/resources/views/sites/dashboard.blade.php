@extends('sites.layout')

@section('content')
<div class="flex flex-col md:flex-row gap-4 p-4">
    <!-- Sous-fenêtre 1 -->
    <div class="flex-1 bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-2">Fenêtre 1</h2>
        <!-- Contenu spécifique -->
    </div>

    <!-- Sous-fenêtre 2 -->
    <div class="flex-1 bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-2">Fenêtre 2</h2>
        <!-- Contenu spécifique -->
    </div>

    <!-- Sous-fenêtre 3 -->
    <div class="flex-1 bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-2">Fenêtre 3</h2>
        <!-- Contenu spécifique -->
    </div>
</div>
@endsection
