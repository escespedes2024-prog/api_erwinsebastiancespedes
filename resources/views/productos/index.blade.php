<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos | Platzi Fake Store API Style</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Shared Premium Vanilla CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">
        
        <!-- Header -->
        <header>
            <div class="logo-section">
                <h1>Fake Store Catalog</h1>
                <p>Gestión de Productos con estructura Platzi Fake Store API</p>
            </div>
            <div class="header-actions">
                <button class="theme-toggle" id="themeToggleBtn" aria-label="Cambiar tema">
                    <!-- Sun Icon -->
                    <svg id="sunIcon" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <!-- Moon Icon -->
                    <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <a href="{{ route('productos.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    Nuevo Producto
                </a>
            </div>
        </header>

        <!-- Flash Success Message -->
        @if(session('success'))
            <div class="alert-banner alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Search and Filters Form -->
        <section class="search-filter-section">
            <form action="{{ route('productos.index') }}" method="GET" class="search-form">
                <div class="search-inputs">
                    <div class="input-group">
                        <label for="searchTitle">Buscar Producto</label>
                        <input type="text" name="title" id="searchTitle" class="input-control" placeholder="Escribe el nombre del producto..." value="{{ request('title') }}">
                    </div>
                    <div class="input-group">
                        <label for="categoryFilter">Categoría</label>
                        <select name="category_id" id="categoryFilter" class="input-control">
                            <option value="all">Todas las Categorías</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="priceMax">Precio Máximo ($)</label>
                        <input type="number" name="price_max" id="priceMax" class="input-control" placeholder="Ej: 150" min="0" value="{{ request('price_max') }}">
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Filtrar</button>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary" title="Limpiar Filtros">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        </a>
                    </div>
                </div>
            </form>
        </section>

        <!-- Product Grid -->
        <main class="product-grid">
            @forelse($products as $product)
                @php
                    $imgUrl = (!empty($product->images) && count($product->images) > 0) ? $product->images[0] : 'https://placehold.co/600x400?text=Sin+Imagen';
                @endphp
                <div class="product-card">
                    <div class="product-card-image">
                        <span class="product-card-category">{{ $product->category->name }}</span>
                        <img src="{{ $imgUrl }}" alt="{{ $product->title }}" onerror="this.src='https://placehold.co/600x400?text=Sin+Imagen'">
                    </div>
                    <div class="product-card-body">
                        <h3 class="product-card-title">{{ $product->title }}</h3>
                        <div class="product-card-price">${{ number_format($product->price, 2) }}</div>
                        <div class="product-card-actions">
                            <a href="{{ route('productos.show', $product->id) }}" class="action-text-btn">Ver Detalle</a>
                            <a href="{{ route('productos.edit', $product->id) }}" class="action-icon-btn edit" title="Editar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            </a>
                            <form action="{{ route('productos.destroy', $product->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar el producto &quot;{{ $product->title }}&quot;? Esta acción no se puede deshacer.');" style="display:contents;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-icon-btn delete" title="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 0 1 5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <h3>No se encontraron productos</h3>
                    <p>No hay artículos que coincidan con tu búsqueda. Intenta limpiar los filtros.</p>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Limpiar Filtros</a>
                </div>
            @endforelse
        </main>

    </div>

    <!-- Footer -->
    <footer class="app-footer">
        <p>&copy; 2026 Erwin Sebastián Céspedes. Desarrollado con 💜 y Laravel.</p>
    </footer>

    <!-- Theme toggler logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadTheme();
            document.getElementById('themeToggleBtn').addEventListener('click', toggleTheme);
        });

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcons(newTheme);
        }

        function loadTheme() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcons(savedTheme);
        }

        function updateThemeIcons(theme) {
            const sunIcon = document.getElementById('sunIcon');
            const moonIcon = document.getElementById('moonIcon');
            if (theme === 'dark') {
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'block';
            } else {
                sunIcon.style.display = 'block';
                moonIcon.style.display = 'none';
            }
        }
    </script>
</body>
</html>
