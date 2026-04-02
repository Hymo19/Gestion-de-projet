<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Stock')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Sidebar --}}
    <div class="flex min-h-screen">
        <aside class="w-64 bg-indigo-900 text-white flex flex-col fixed h-full">
            <div class="px-6 py-5 text-xl font-bold border-b border-indigo-700">
                🏪 GestionStock
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-700' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('products.*') ? 'bg-indigo-700' : '' }}">
                    📦 Produits
                </a>
                @if(Auth::user()->isAdmin())
                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('categories.*') ? 'bg-indigo-700' : '' }}">
                    🗂️ Catégories
                </a>
                @endif
                <a href="{{ route('clients.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('clients.*') ? 'bg-indigo-700' : '' }}">
                    👥 Clients
                </a>
                <a href="{{ route('cart.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('cart.*') ? 'bg-indigo-700' : '' }}">
                    🛒 Panier
                    @php
                        $cartCount = \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity');
                    @endphp
                    @if($cartCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('invoices.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('invoices.*') ? 'bg-indigo-700' : '' }}">
                    🧾 Factures
                </a>
            </nav>

            {{-- Utilisateur connecté --}}
            <div class="px-4 py-4 border-t border-indigo-700">
                <p class="text-sm text-indigo-300">{{ Auth::user()->name }}</p>
                <p class="text-xs text-indigo-400 mb-3">{{ ucfirst(Auth::user()->role) }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-sm bg-indigo-700 hover:bg-red-600 py-2 rounded-lg transition">
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        {{-- Contenu principal --}}
        <main class="ml-64 flex-1 p-8">

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>