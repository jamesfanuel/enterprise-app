<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'ERP System' }}</title>
  @vite('resources/css/app.css')
</head>
<body class="flex h-screen bg-gray-100 text-gray-800">

  @php
    $module = request()->segment(2); // ambil modul dari URL (/dashboard/FI)
    $module = strtoupper($module ?? 'FI'); // default FI
    $masters = [
        'FI' => ['Chart of Accounts', 'Vendors', 'Customers'],
        'CO' => ['Cost Centers', 'Profit Centers', 'Projects'],
        'MM' => ['Materials', 'Vendors', 'Inventory'],
    ];
  @endphp

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-900 text-gray-100 hidden md:flex flex-col">
    <div class="px-6 py-4 text-2xl font-bold border-b border-gray-700">
      {{ $module }} Panel
    </div>
    <nav class="flex-1 px-4 py-6 space-y-2">
      <a href="/dashboard/{{ $module }}" 
         class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->is('dashboard/'.$module) ? 'bg-gray-800' : '' }}">
        Dashboard
      </a>

      <!-- Master with sub-menu -->
      <div x-data="{ open: false }" class="space-y-1">
        <button @click="open = !open"
          class="flex items-center justify-between w-full px-3 py-2 rounded-lg hover:bg-gray-800 focus:outline-none">
          <span>Master</span>
          <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div x-show="open" class="ml-4 space-y-1" x-transition>
          @foreach($masters[$module] as $item)
            <a href="#" class="block px-3 py-2 text-sm rounded-lg hover:bg-gray-800">{{ $item }}</a>
          @endforeach
        </div>
      </div>
    </nav>
    <div class="px-4 py-4 border-t border-gray-700">
      <form method="POST" action="/logout">
        @csrf
        <button class="w-full py-2 text-sm bg-red-600 hover:bg-red-700 rounded-lg">Logout</button>
      </form>
    </div>
  </aside>

  <!-- Main content -->
  <div class="flex-1 flex flex-col">
    <!-- Header -->
    <header class="flex items-center justify-between px-6 py-4 bg-white shadow">
      <h1 class="text-xl font-semibold">@yield('page-title', 'Dashboard')</h1>
      <div class="flex items-center space-x-4">
        <span class="text-gray-600">Hello, {{ Auth::user()->name ?? 'Guest' }}</span>
        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'G' }}" class="w-8 h-8 rounded-full" />
      </div>
    </header>

    <!-- Page content -->
    <main class="flex-1 p-6 overflow-y-auto">
      @yield('content')
    </main>
  </div>

  <!-- AlpineJS for dropdown -->
  <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
