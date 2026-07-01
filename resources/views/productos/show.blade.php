<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} | Detalle del Producto</title>
    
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
                <h1>Detalle de Producto</h1>
                <p>Información completa del producto seleccionado</p>
            </div>
            <div class="header-actions">
                <button class="theme-toggle" id="themeToggleBtn" aria-label="Cambiar tema">
                    <svg id="sunIcon" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Volver al Catálogo
                </a>
            </div>
        </header>

        <!-- Product Detail Card -->
        <main>
            <div class="detail-layout-card">
                @php
                    $imgUrl = (!empty($product->images) && count($product->images) > 0) ? $product->images[0] : 'https://placehold.co/600x400?text=Sin+Imagen';
                @endphp
                <div class="detail-image-box">
                    <img src="{{ $imgUrl }}" alt="{{ $product->title }}" onerror="this.src='https://placehold.co/600x400?text=Sin+Imagen'">
                </div>
                <div class="detail-info-box">
                    <span class="detail-category-badge">{{ $product->category->name }}</span>
                    <h2 class="detail-product-title">{{ $product->title }}</h2>
                    <div class="detail-product-price">${{ number_format($product->price, 2) }}</div>
                    <p class="detail-product-desc">{{ $product->description }}</p>
                    
                    <div class="detail-product-meta">
                        <span>ID del Producto: <strong>{{ $product->id }}</strong></span>
                        <span>Creado el: <strong>{{ $product->created_at->setTimezone('America/La_Paz')->translatedFormat('d \d\e F \d\e Y, H:i') }}</strong></span>
                        <span>Última actualización: <strong>{{ $product->updated_at->setTimezone('America/La_Paz')->translatedFormat('d \d\e F \d\e Y, H:i') }}</strong></span>
                    </div>

                    <div class="detail-actions-footer">
                        <a href="{{ route('productos.edit', $product->id) }}" class="btn btn-primary" style="flex:1;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            Editar Producto
                        </a>
                        <form action="{{ route('productos.destroy', $product->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto? Esta acción no se puede deshacer.');" style="flex:1; display:flex;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width:100%;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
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

        // Load local theme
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
