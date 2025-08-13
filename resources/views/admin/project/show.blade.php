@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex flex-row bg-gray-200">
        <div class="flex flex-col w-56 bg-gray-400 overflow-hidden mr-5">
            <div class="flex items-center justify-center gap-2 h-20 shadow-md">
                    <a href="{{ route('admin.index', ['user']) }}"
                        class="flex text-center gap-1 items-center text-white text-lg border border-solid rounded-xl hover:bg-gray-700">
                        <svg class="w-8 h-8 text-white text-center" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14M5 12l4-4m-4 4 4 4" />
                        </svg>
                    </a>
                <h1 class="text-lg uppercase text-white font-bold">{{ $project->name }}</h1>
            </div>
            <ul class="flex flex-col py-4">
                @foreach ($project->subSystem as $subSystem)
                    <li class="bg-gray-300 mb-3">
                        <a href="{{ $subSystem->category === 'bulk_material'
                            ? route('admin.project.subSystembulkmaterial', [
                                'project' => $project->id,
                                'subSystem' => $subSystem->id,
                            ])
                            : route('admin.project.subSystem', ['project' => $project->id, 'subSystem' => $subSystem->id]) }}"
                            class="flex flex-row items-center justify-center h-12 transform hover:translate-x-2 transition-transform ease-in duration-200 hover:text-gray-800">
                            <span
                                class="text-lg font-medium 
                {{ $subSystem->category === 'bulk_material' ? 'text-red-600' : '' }}
                {{ $subSystem->category === 'badgetory' ? 'text-green-600' : '' }}
                {{ !in_array($subSystem->category, ['bulk_material', 'badgetory']) ? 'text-gray-600' : '' }}
            ">
                                {{ $subSystem->name }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        @yield('showLayout')
    </div>

    <!-- Script for form submission -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('menuButton');
            const dropdownMenu = document.getElementById('dropdownMenu');
            const subSystemInput = document.getElementById('subSystem');
            const subSystemForm = document.getElementById('subSystemForm');

            // Toggle dropdown visibility
            menuButton.addEventListener('click', function() {
                dropdownMenu.classList.toggle('hidden');
            });

            // Set hidden input value and submit form when a dropdown item is clicked
            dropdownMenu.addEventListener('click', function(event) {
                if (event.target.tagName === 'LI') {
                    const selectedValue = event.target.getAttribute('data-value');
                    subSystemInput.value = selectedValue;
                    subSystemForm.submit();
                }
            });
        });
    </script>
@endsection
