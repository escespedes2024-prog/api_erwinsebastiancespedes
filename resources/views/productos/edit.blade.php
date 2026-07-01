<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto | {{ $product->title }}</title>
    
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
                <h1>Editar Producto</h1>
                <p>Modifica la información del producto "{{ $product->title }}"</p>
            </div>
            <div class="header-actions">
                <button class="theme-toggle" id="themeToggleBtn" aria-label="Cambiar tema">
                    <svg id="sunIcon" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </header>

        <!-- Form Card -->
        <main>
            <div class="form-card">
                <form action="{{ route('productos.update', $product->id) }}" method="POST" class="form-grid" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <!-- Title -->
                    <div class="input-group @error('title') invalid @enderror">
                        <label for="formTitle">Título del Producto <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="title" id="formTitle" class="input-control" placeholder="Ej: Zapatillas para correr" value="{{ old('title', $product->title) }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Price and Category -->
                    <div class="form-row-2">
                        <div class="input-group @error('price') invalid @enderror">
                            <label for="formPrice">Precio ($) <span style="color:var(--danger)">*</span></label>
                            <input type="number" name="price" id="formPrice" class="input-control" placeholder="Ej: 89.90" min="0" step="0.01" value="{{ old('price', $product->price) }}">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="input-group @error('category_id') invalid @enderror">
                            <label for="formCategory">Categoría <span style="color:var(--danger)">*</span></label>
                            <select name="category_id" id="formCategory" class="input-control">
                                <option value="">Seleccione...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="input-group @error('description') invalid @enderror">
                        <label for="formDescription">Descripción <span style="color:var(--danger)">*</span></label>
                        <textarea name="description" id="formDescription" class="input-control" placeholder="Describe los detalles principales del producto..." rows="4">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Image URL -->
                    @php
                        $imgUrl = (!empty($product->images) && count($product->images) > 0) ? $product->images[0] : '';
                    @endphp
                    <div class="input-group @error('image') invalid @enderror">
                        <label for="formImage">URL de la Imagen <span style="color:var(--danger)">*</span></label>
                        <input type="url" name="image" id="formImage" class="input-control" placeholder="Ej: https://imagenes.com/mi-foto.jpg" value="{{ old('image', $imgUrl) }}">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Actions -->
                    <div style="display:flex; justify-content:flex-end; gap:0.75rem; border-top: 1px solid var(--card-border); padding-top:1.5rem; margin-top:1rem;">
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    </div>
                </form>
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
