<x-app-layout>
    <x-slot name="header">
        <div class="header-container">
            <div class="header-gradient"></div>
            
            <div class="header-content">
                <!-- Logo et Titre -->
                <div class="flex items-center gap-4">
                    <div class="logo-container">
                        <div class="logo-icon">
                            <svg class="logo-svg" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" 
                                      fill="currentColor" 
                                      class="text-orange-500"/>
                                <path d="M12 2V17.77M12 2L8.91 8.26L2 9.27L7 14.14L5.82 21.02L12 17.77M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77" 
                                      stroke="currentColor" 
                                      stroke-width="1.5" 
                                      class="text-orange-600"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="flex flex-col">
                        <h1 class="header-title">
                            {{ __('Modifier le Produit') }}
                        </h1>
                        <div class="header-subtitle">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Modifiez les informations de votre produit
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="header-actions">
                    <a href="{{ route('produits.show', $produit) }}" class="back-button">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour aux détails
                    </a>
                </div>
            </div>
        </div>

        <style>
            .header-container {
                position: relative;
                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                border-radius: 0 0 24px 24px;
                overflow: hidden;
                padding: 1.5rem 2rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .header-gradient {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 100%;
                background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            }

            .header-content {
                position: relative;
                z-index: 10;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 2rem;
                flex-wrap: wrap;
            }

            .logo-container {
                width: 60px;
                height: 60px;
            }

            .logo-icon {
                width: 100%;
                height: 100%;
                background: white;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                transition: all 0.3s ease;
            }

            .logo-svg {
                width: 36px;
                height: 36px;
            }

            .header-title {
                font-size: 1.75rem;
                font-weight: 900;
                background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                letter-spacing: -0.5px;
                margin: 0;
            }

            .header-subtitle {
                margin-top: 0.5rem;
                color: rgba(255, 255, 255, 0.9);
                font-size: 0.95rem;
                font-weight: 500;
            }

            .header-actions {
                display: flex;
                gap: 1rem;
            }

            .back-button {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.75rem 1.5rem;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                color: white;
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.95rem;
                transition: all 0.3s ease;
            }

            .back-button:hover {
                background: rgba(255, 255, 255, 0.2);
                border-color: rgba(255, 255, 255, 0.3);
                transform: translateY(-2px);
            }

            @media (max-width: 768px) {
                .header-content {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 1.5rem;
                }
                
                .header-actions {
                    width: 100%;
                }
                
                .back-button {
                    width: 100%;
                    justify-content: center;
                }
            }
        </style>
    </x-slot>

    <div class="form-section">
        <div class="container">
            <!-- Steps Progress -->
            <div class="form-steps">
                <div class="steps-progress">
                    <div class="progress-bar" style="width: 66%"></div>
                </div>
                <div class="steps-indicators">
                    <div class="step completed">
                        <div class="step-icon">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="step-label">Informations</span>
                    </div>
                    <div class="step active">
                        <div class="step-icon">2</div>
                        <span class="step-label">Modification</span>
                    </div>
                    <div class="step">
                        <div class="step-icon">3</div>
                        <span class="step-label">Confirmation</span>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <form action="{{ route('produits.update', $produit) }}" method="POST" enctype="multipart/form-data" class="product-form" id="productForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Card: Basic Information -->
                    <div class="form-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="card-title">Informations de base</h3>
                            <p class="card-subtitle">Les champs marqués d'un * sont obligatoires</p>
                        </div>
                        
                        <div class="card-content">
                            <!-- Nom du produit -->
                            <div class="form-group">
                                <label for="nom" class="form-label">
                                    Nom du produit *
                                    <span class="label-hint">Ex: Smartphone iPhone 13 Pro Max</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="nom" 
                                           name="nom" 
                                           value="{{ old('nom', $produit->nom) }}" 
                                           class="form-input"
                                           placeholder="Entrez le nom du produit"
                                           required
                                           autofocus>
                                </div>
                                @error('nom')
                                    <div class="error-message">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="char-count" id="nomCharCount">{{ strlen($produit->nom) }}/100 caractères</div>
                            </div>

                            <!-- Prix -->
                            <div class="form-group">
                                <label for="prix" class="form-label">
                                    Prix *
                                    <span class="label-hint">Prix de vente en FCFA</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <input type="number" 
                                           id="prix" 
                                           name="prix" 
                                           step="0.01" 
                                           min="0" 
                                           value="{{ old('prix', $produit->prix) }}" 
                                           class="form-input"
                                           placeholder="0.00"
                                           required>
                                    <div class="input-suffix">FCFA</div>
                                </div>
                                @error('prix')
                                    <div class="error-message">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="price-format">
                                    Format: <span id="priceFormatted">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                </div>
                            </div>

                            <!-- Catégorie -->
                            <div class="form-group">
                                <label for="categorie" class="form-label">
                                    Catégorie *
                                    <span class="label-hint">Sélectionnez la catégorie du produit</span>
                                </label>
                                <div class="select-group">
                                    <div class="select-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                    <select id="categorie" name="categorie_id" class="form-select" required>
                                        <option value="">Sélectionnez une catégorie</option>
                                        <option value="1" {{ old('categorie_id', '1') == '1' ? 'selected' : '' }}>Électronique</option>
                                        <option value="2" {{ old('categorie_id', '1') == '2' ? 'selected' : '' }}>Mode & Accessoires</option>
                                        <option value="3" {{ old('categorie_id', '1') == '3' ? 'selected' : '' }}>Maison & Jardin</option>
                                        <option value="4" {{ old('categorie_id', '1') == '4' ? 'selected' : '' }}>Santé & Beauté</option>
                                        <option value="5" {{ old('categorie_id', '1') == '5' ? 'selected' : '' }}>Sports & Loisirs</option>
                                        <option value="6" {{ old('categorie_id', '1') == '6' ? 'selected' : '' }}>Autres</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Product Details -->
                    <div class="form-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="card-title">Détails du produit</h3>
                            <p class="card-subtitle">Décrivez votre produit en détail</p>
                        </div>
                        
                        <div class="card-content">
                            <!-- Détails -->
                            <div class="form-group">
                                <label for="details" class="form-label">
                                    Description détaillée
                                    <span class="label-hint">Incluez les spécifications, caractéristiques, avantages</span>
                                </label>
                                <div class="textarea-group">
                                    <textarea id="details" 
                                              name="details" 
                                              rows="6" 
                                              class="form-textarea"
                                              placeholder="Décrivez votre produit en détail...">{{ old('details', $produit->details) }}</textarea>
                                    <div class="textarea-tools">
                                        <button type="button" class="tool-btn" data-tool="bold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="tool-btn" data-tool="italic">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="tool-btn" data-tool="list">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                @error('details')
                                    <div class="error-message">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="char-count" id="detailsCharCount">{{ strlen($produit->details ?? '') }}/2000 caractères</div>
                            </div>

                            <!-- Quantité en stock -->
                            <div class="form-group">
                                <label for="stock" class="form-label">
                                    Quantité en stock *
                                    <span class="label-hint">Nombre d'unités disponibles</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                    </div>
                                    <input type="number" 
                                           id="stock" 
                                           name="stock" 
                                           min="0" 
                                           value="{{ old('stock', $produit->stock ?? 0) }}" 
                                           class="form-input"
                                           placeholder="0"
                                           required>
                                </div>
                                <div class="stock-status" id="stockStatus">
                                    @php
                                        $stock = old('stock', $produit->stock ?? 0);
                                        $status = $stock == 0 ? 'out' : ($stock <= 10 ? 'low' : 'available');
                                        $statusText = $stock == 0 ? 'Rupture de stock' : ($stock <= 10 ? 'Stock faible' : 'En stock');
                                        $statusColor = $stock == 0 ? '#ef4444' : ($stock <= 10 ? '#f59e0b' : '#10b981');
                                    @endphp
                                    <span class="status-indicator" style="background: {{ $statusColor }}"></span>
                                    <span class="status-text">{{ $statusText }}</span>
                                </div>
                            </div>

                            <!-- SKU -->
                            <div class="form-group">
                                <label for="sku" class="form-label">
                                    SKU (Référence)
                                    <span class="label-hint">Code unique d'identification du produit</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="sku" 
                                           name="sku" 
                                           value="{{ old('sku', $produit->sku ?? 'PROD-' . strtoupper(substr(md5($produit->id), 0, 8))) }}" 
                                           class="form-input"
                                           placeholder="Ex: PROD-001-2024">
                                    <button type="button" class="generate-btn" id="generateSku">
                                        Régénérer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Product Image -->
                    <div class="form-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="card-title">Image du produit</h3>
                            <p class="card-subtitle">Téléchargez une nouvelle image ou conservez l'actuelle</p>
                        </div>
                        
                        <div class="card-content">
                            <!-- Current Image -->
                            <div class="current-image-section">
                                <div class="current-image-label">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Image actuelle</span>
                                </div>
                                <div class="current-image-preview">
                                    <img src="{{ asset('storage/' . $produit->image) }}" 
                                         alt="{{ $produit->nom }}" 
                                         class="current-image">
                                    <div class="current-image-info">
                                        <span class="image-name">{{ basename($produit->image) }}</span>
                                        <span class="image-size">Image actuelle</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Area -->
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-placeholder">
                                    <svg class="upload-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div class="upload-text">
                                        <span class="upload-title">Glissez-déposez une nouvelle image</span>
                                        <span class="upload-subtitle">ou cliquez pour parcourir</span>
                                    </div>
                                    <input type="file" 
                                           id="image" 
                                           name="image" 
                                           accept="image/jpeg,image/png,image/jpg,image/webp"
                                           class="upload-input">
                                </div>
                                <div class="upload-requirements">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Formats acceptés: JPG, PNG, WebP • Taille max: 5MB • Laisser vide pour conserver l'image actuelle</span>
                                </div>
                            </div>

                            <!-- New Image Preview -->
                            <div class="image-preview" id="imagePreview">
                                <div class="preview-placeholder">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="preview-text">Aperçu de la nouvelle image</p>
                                </div>
                                <img id="previewImage" class="preview-image" alt="Aperçu de l'image">
                                <button type="button" class="preview-remove" id="removePreview">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            @error('image')
                                <div class="error-message">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="{{ route('produits.show', $produit) }}" class="cancel-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Annuler
                        </a>
                        <div class="action-buttons">
                            <button type="button" class="preview-btn" id="previewBtn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Aperçu
                            </button>
                            <button type="submit" class="submit-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Section principale */
        .form-section {
            min-height: calc(100vh - 200px);
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 2rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Steps Progress */
        .form-steps {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .steps-progress {
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .steps-indicators {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #6b7280;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.completed .step-icon {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .step.active .step-icon {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        .step-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
            text-align: center;
        }

        .step.active .step-label {
            color: #111827;
            font-weight: 600;
        }

        /* Form Container */
        .form-container {
            background: transparent;
        }

        /* Form Cards */
        .form-card {
            background: white;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f1f1;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-icon svg {
            width: 24px;
            height: 24px;
            color: #8b5cf6;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .card-content {
            padding: 1.5rem;
        }

        /* Current Image Section */
        .current-image-section {
            margin-bottom: 2rem;
        }

        .current-image-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .current-image-preview {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .current-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .current-image-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .image-name {
            font-weight: 600;
            color: #111827;
            font-size: 0.95rem;
        }

        .image-size {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .label-hint {
            display: block;
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 400;
            margin-top: 0.25rem;
        }

        /* Input Groups */
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: #6b7280;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #111827;
            background: white;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .input-suffix {
            position: absolute;
            right: 1rem;
            color: #6b7280;
            font-size: 0.95rem;
            pointer-events: none;
        }

        /* Select Groups */
        .select-group {
            position: relative;
        }

        .select-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            pointer-events: none;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 3rem 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #111827;
            background: white;
            appearance: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        /* Textarea Groups */
        .textarea-group {
            position: relative;
        }

        .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #111827;
            background: white;
            resize: vertical;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        .textarea-tools {
            position: absolute;
            bottom: 0.75rem;
            right: 0.75rem;
            display: flex;
            gap: 0.5rem;
        }

        .tool-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .tool-btn:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
        }

        /* Character Count */
        .char-count {
            text-align: right;
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        /* Price Format */
        .price-format {
            text-align: right;
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        #priceFormatted {
            font-weight: 600;
            color: #111827;
        }

        /* Stock Status */
        .stock-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-text {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Generate Button */
        .generate-btn {
            position: absolute;
            right: 1rem;
            padding: 0.5rem 1rem;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .generate-btn:hover {
            background: #e5e7eb;
        }

        /* Upload Area */
        .upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .upload-area:hover {
            border-color: #8b5cf6;
            background: #f5f3ff;
        }

        .upload-area.dragover {
            border-color: #8b5cf6;
            background: #ede9fe;
        }

        .upload-placeholder {
            position: relative;
        }

        .upload-icon {
            width: 64px;
            height: 64px;
            color: #9ca3af;
            margin: 0 auto 1rem;
        }

        .upload-text {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .upload-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
        }

        .upload-subtitle {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .upload-input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-requirements {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Image Preview */
        .image-preview {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            min-height: 200px;
            display: none;
        }

        .image-preview.has-image {
            display: block;
        }

        .preview-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .preview-text {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .image-preview.has-image .preview-image {
            display: block;
        }

        .image-preview.has-image .preview-placeholder {
            display: none;
        }

        .preview-remove {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            width: 36px;
            height: 36px;
            background: rgba(0, 0, 0, 0.5);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preview-remove:hover {
            background: rgba(0, 0, 0, 0.7);
            transform: scale(1.1);
        }

        /* Error Messages */
        .error-message {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            padding: 0.75rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #dc2626;
            font-size: 0.875rem;
        }

        .error-message svg {
            flex-shrink: 0;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 2rem 0;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
        }

        .cancel-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            color: #4b5563;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cancel-btn:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
            transform: translateY(-2px);
        }

        .preview-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            color: #4b5563;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .preview-btn:hover {
            background: #e5e7eb;
            border-color: #d1d5db;
            transform: translateY(-2px);
        }

        .submit-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 2rem;
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.2);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-steps {
                padding: 1.5rem;
            }
            
            .steps-indicators {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }
            
            .step {
                flex-direction: row;
                gap: 1rem;
            }
            
            .step-icon {
                margin-bottom: 0;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: space-between;
            }
            
            .cancel-btn,
            .preview-btn,
            .submit-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 640px) {
            .form-section {
                padding: 1rem 0;
            }
            
            .card-content {
                padding: 1rem;
            }
            
            .upload-area {
                padding: 1.5rem;
            }
            
            .current-image-preview {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Nom du produit - Caractère count
            const nomInput = document.getElementById('nom');
            const nomCharCount = document.getElementById('nomCharCount');
            
            nomInput.addEventListener('input', function() {
                const count = this.value.length;
                nomCharCount.textContent = `${count}/100 caractères`;
                
                if (count > 100) {
                    nomCharCount.style.color = '#ef4444';
                } else if (count > 80) {
                    nomCharCount.style.color = '#f59e0b';
                } else {
                    nomCharCount.style.color = '#6b7280';
                }
            });

            // Prix - Formatage
            const prixInput = document.getElementById('prix');
            const priceFormatted = document.getElementById('priceFormatted');
            
            prixInput.addEventListener('input', function() {
                const value = parseFloat(this.value) || 0;
                const formatted = new Intl.NumberFormat('fr-FR').format(value);
                priceFormatted.textContent = `${formatted} FCFA`;
                
                // Animation
                priceFormatted.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    priceFormatted.style.transform = 'scale(1)';
                }, 150);
            });

            // Détails - Caractère count
            const detailsTextarea = document.getElementById('details');
            const detailsCharCount = document.getElementById('detailsCharCount');
            
            detailsTextarea.addEventListener('input', function() {
                const count = this.value.length;
                detailsCharCount.textContent = `${count}/2000 caractères`;
                
                if (count > 2000) {
                    detailsCharCount.style.color = '#ef4444';
                } else if (count > 1800) {
                    detailsCharCount.style.color = '#f59e0b';
                } else {
                    detailsCharCount.style.color = '#6b7280';
                }
            });

            // Stock - Statut
            const stockInput = document.getElementById('stock');
            const stockStatus = document.getElementById('stockStatus');
            const statusIndicator = stockStatus.querySelector('.status-indicator');
            const statusText = stockStatus.querySelector('.status-text');
            
            stockInput.addEventListener('input', function() {
                const value = parseInt(this.value) || 0;
                let color, text;
                
                if (value === 0) {
                    color = '#ef4444';
                    text = 'Rupture de stock';
                } else if (value <= 10) {
                    color = '#f59e0b';
                    text = 'Stock faible';
                } else {
                    color = '#10b981';
                    text = 'En stock';
                }
                
                statusIndicator.style.background = color;
                statusText.textContent = text;
            });

            // Générer SKU
            const generateSkuBtn = document.getElementById('generateSku');
            const skuInput = document.getElementById('sku');
            
            generateSkuBtn.addEventListener('click', function() {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let sku = 'PROD-';
                
                for (let i = 0; i < 8; i++) {
                    sku += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                
                sku += '-';
                sku += new Date().getFullYear().toString().substr(-2);
                
                skuInput.value = sku;
                
                // Animation
                skuInput.style.transform = 'scale(1.02)';
                skuInput.style.boxShadow = '0 0 0 2px rgba(139, 92, 246, 0.2)';
                setTimeout(() => {
                    skuInput.style.transform = 'scale(1)';
                    skuInput.style.boxShadow = 'none';
                }, 300);
            });

            // Upload d'image
            const uploadArea = document.getElementById('uploadArea');
            const uploadInput = document.getElementById('image');
            const imagePreview = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');
            const removePreviewBtn = document.getElementById('removePreview');

            // Drag and drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                uploadArea.classList.add('dragover');
            }

            function unhighlight() {
                uploadArea.classList.remove('dragover');
            }

            // Gestion du drop
            uploadArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleFiles(files);
            }

            // Gestion du click
            uploadInput.addEventListener('change', function(e) {
                handleFiles(this.files);
            });

            function handleFiles(files) {
                if (files.length === 0) return;
                
                const file = files[0];
                
                // Validation du type de fichier
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Type de fichier non supporté. Veuillez choisir une image JPG, PNG ou WebP.');
                    return;
                }
                
                // Validation de la taille (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Le fichier est trop volumineux. Taille maximale: 5MB.');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    imagePreview.classList.add('has-image');
                };
                reader.readAsDataURL(file);
            }

            // Supprimer la preview
            removePreviewBtn.addEventListener('click', function() {
                previewImage.src = '';
                imagePreview.classList.remove('has-image');
                uploadInput.value = '';
            });

            // Outils de texte pour la description
            const toolBtns = document.querySelectorAll('.tool-btn');
            toolBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tool = this.dataset.tool;
                    const textarea = document.getElementById('details');
                    const start = textarea.selectionStart;
                    const end = textarea.selectionEnd;
                    const selectedText = textarea.value.substring(start, end);
                    
                    let newText = '';
                    
                    switch(tool) {
                        case 'bold':
                            newText = `**${selectedText}**`;
                            break;
                        case 'italic':
                            newText = `*${selectedText}*`;
                            break;
                        case 'list':
                            newText = `• ${selectedText}`;
                            break;
                    }
                    
                    textarea.value = textarea.value.substring(0, start) + newText + textarea.value.substring(end);
                    textarea.focus();
                    textarea.selectionStart = start + newText.length;
                    textarea.selectionEnd = start + newText.length;
                    
                    // Trigger input event for character count
                    textarea.dispatchEvent(new Event('input'));
                });
            });

            // Preview button
            const previewBtn = document.getElementById('previewBtn');
            previewBtn.addEventListener('click', function() {
                // Collect form data
                const formData = {
                    nom: document.getElementById('nom').value,
                    prix: document.getElementById('prix').value,
                    details: document.getElementById('details').value,
                    stock: document.getElementById('stock').value,
                    sku: document.getElementById('sku').value,
                    image: document.getElementById('previewImage').src || '{{ asset('storage/' . $produit->image) }}'
                };
                
                // Create preview modal
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0, 0, 0, 0.5);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 9999;
                    animation: fadeIn 0.3s ease;
                `;
                
                modal.innerHTML = `
                    <div style="
                        background: white;
                        padding: 2rem;
                        border-radius: 20px;
                        max-width: 500px;
                        width: 90%;
                        max-height: 90vh;
                        overflow-y: auto;
                        animation: slideUp 0.3s ease;
                    ">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h2 style="font-size: 1.5rem; font-weight: 700; color: #111827;">Aperçu des modifications</h2>
                            <button id="closePreview" style="
                                background: transparent;
                                border: none;
                                color: #6b7280;
                                cursor: pointer;
                                padding: 0.5rem;
                                border-radius: 8px;
                                transition: all 0.3s ease;
                            ">
                                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <div>
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Nom du produit</h3>
                                <p style="color: #4b5563;">${formData.nom}</p>
                            </div>
                            
                            <div>
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Prix</h3>
                                <p style="color: #4b5563; font-size: 1.25rem; font-weight: 700;">
                                    ${new Intl.NumberFormat('fr-FR').format(formData.prix)} FCFA
                                </p>
                            </div>
                            
                            <div>
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Stock</h3>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 8px; height: 8px; border-radius: 50%; background: ${formData.stock == 0 ? '#ef4444' : (formData.stock <= 10 ? '#f59e0b' : '#10b981')}"></div>
                                    <span style="color: #4b5563;">
                                        ${formData.stock == 0 ? 'Rupture de stock' : (formData.stock <= 10 ? 'Stock faible' : 'En stock')} (${formData.stock} unités)
                                    </span>
                                </div>
                            </div>
                            
                            <div>
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">SKU</h3>
                                <p style="color: #4b5563; background: #f3f4f6; padding: 0.5rem 0.75rem; border-radius: 6px; display: inline-block;">
                                    ${formData.sku}
                                </p>
                            </div>
                            
                            ${formData.details ? `
                                <div>
                                    <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Description</h3>
                                    <div style="color: #4b5563; line-height: 1.6; max-height: 200px; overflow-y: auto; padding: 0.5rem;">
                                        ${formData.details.replace(/\n/g, '<br>')}
                                    </div>
                                </div>
                            ` : ''}
                            
                            <div>
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem;">Image</h3>
                                <div style="width: 150px; height: 150px; border-radius: 12px; overflow: hidden; border: 2px solid #e5e7eb;">
                                    <img src="${formData.image}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end;">
                            <button id="confirmPreview" style="
                                padding: 0.875rem 2rem;
                                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                                border: none;
                                border-radius: 10px;
                                color: white;
                                font-weight: 600;
                                cursor: pointer;
                                transition: all 0.3s ease;
                                box-shadow: 0 4px 15px rgba(139, 92, 246, 0.2);
                            ">
                                Compris
                            </button>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(modal);
                
                // Add styles for animations
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes fadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }
                    @keyframes slideUp {
                        from { transform: translateY(20px); opacity: 0; }
                        to { transform: translateY(0); opacity: 1; }
                    }
                `;
                document.head.appendChild(style);
                
                // Handle close
                modal.querySelector('#closePreview').addEventListener('click', function() {
                    modal.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => {
                        modal.remove();
                        style.remove();
                    }, 300);
                });
                
                // Handle confirm
                modal.querySelector('#confirmPreview').addEventListener('click', function() {
                    modal.querySelector('#closePreview').click();
                });
                
                // Close modal on background click
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        modal.querySelector('#closePreview').click();
                    }
                });
            });

            // Validation du formulaire
            const form = document.getElementById('productForm');
            const submitBtn = form.querySelector('.submit-btn');
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validation des champs requis
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#ef4444';
                        field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                    } else {
                        field.style.borderColor = '#10b981';
                        field.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Mise à jour en cours...
                    `;
                }
            });

            // Reset border on focus
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#8b5cf6';
                    this.style.boxShadow = '0 0 0 3px rgba(139, 92, 246, 0.1)';
                });
                
                input.addEventListener('blur', function() {
                    if (!this.value.trim() && this.hasAttribute('required')) {
                        this.style.borderColor = '#ef4444';
                        this.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                    } else if (this.value.trim()) {
                        this.style.borderColor = '#10b981';
                        this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                    } else {
                        this.style.borderColor = '#e5e7eb';
                        this.style.boxShadow = 'none';
                    }
                });
            });

            // Animation au chargement
            const formCards = document.querySelectorAll('.form-card');
            formCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</x-app-layout>