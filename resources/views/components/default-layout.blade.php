@props(['title', 'section_title' => 'Menu'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- <script defer src="https://cdn.jsd></script> -->

    <title>{{ $title}}</title>

</head>
<body class= "bg-zinc-100">
    <main x-data="{open: false}">
        <header class ="flex items-center justify-between sm:justify-start gap-8 bg-while border-b border-zinc-300 sticky top-0 px-3 sm:px-8 py-4">
            <h2 class="text-lg sm:text-xl font-bold">Student Management</h2>
        </header>
        <nav>
            <ul class="hidden sm:flex">
            <li>
                <a href="{{route('dashboard') }}" class= "{{ request()->is('dashboard') ? 'text-black' : 'text-zinc-500' }} block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{route('students.index') }}" class= "{{ request()->is('students') ? 'text-black' : 'text-zinc-500' }} block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                    Student
                </a>
            </li>
            <li>
                <a href="{{route('students.index') }}" class= "{{ request()->is('majors') ? 'text-black' : 'text-zinc-500' }} block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                    Majors
                </a>
            </li>
            <li>
                <a href="{{route('students.index') }}" class= "{{ request()->is('profile') ? 'text-black' : 'text-zinc-500' }} block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                    Profile
                </a>
            </li>
            
            </ul>
        </nav>

        <button x-on:click="open = !open"
        class="block sm:hidden bg-slate-50 border border-slate-400 p-2">
        <i class="ph ph-list block text-slate-400"></i>

        </button>


        <section class="px-3 sm:px-8 py-4 flex flex-col gap-6">
            <h1 class ="text-3xl font-bold">{{$section_title}}</h1>
            {{ $slot }}
        </section>
    </main>
    
</body>
</html>