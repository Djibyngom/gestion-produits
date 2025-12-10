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
                            {{ __('Détails du Produit') }}
                        </h1>
                        <div class="header-subtitle">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Informations complètes du produit
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="header-actions">
                    <a href="{{ route('produits.index') }}" class="back-button">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour au catalogue
                    </a>
                </div>
            </div>
        </div>

        <style>
            .header-container {
                position: relative;
                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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

    <div class="product-detail-section">
        <div class="container">
            <!-- Product Detail Card -->
            <div class="product-detail-card">
                <div class="product-header">
                    <div class="product-badges">
                        <span class="badge badge-stock">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            En stock
                        </span>
                        <span class="badge badge-category">Électronique</span>
                    </div>
                    
                    <div class="product-actions">
                        <a href="{{ route('produits.edit', $produit) }}" class="action-btn edit-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Modifier
                        </a>
                        
                        <form action="{{ route('produits.destroy', $produit) }}" 
                              method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer « {{ $produit->nom }} » ?');"
                              class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>

                <div class="product-content">
                    <!-- Image Gallery -->
                    <div class="product-gallery">
                        <div class="main-image">
                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                 alt="{{ $produit->nom }}" 
                                 class="product-image"
                                 id="mainImage">
                        </div>
                        
                        <!-- Image Thumbnails (si vous avez plusieurs images) -->
                        <div class="image-thumbnails">
                            <div class="thumbnail active" data-image="{{ asset('storage/' . $produit->image) }}">
                                <img src="{{ asset('storage/' . $produit->image) }}" 
                                     alt="{{ $produit->nom }}">
                            </div>
                            <!-- Vous pouvez ajouter d'autres miniatures ici si vous avez plusieurs images -->
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info">
                        <div class="product-meta">
                            <span class="sku">SKU: PROD-{{ strtoupper(substr(md5($produit->id), 0, 8)) }}</span>
                            <span class="views">👁️ {{ rand(100, 1000) }} vues</span>
                        </div>

                        <h1 class="product-title">{{ $produit->nom }}</h1>
                        
                        <!-- Rating -->
                        <div class="product-rating">
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="star {{ $i <= 4 ? 'star-filled' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="rating-count">({{ rand(50, 500) }} avis)</span>
                            <span class="rating-separator">•</span>
                            <span class="sold-count">{{ rand(100, 1000) }} vendus</span>
                        </div>

                        <!-- Pricing -->
                        <div class="product-pricing">
                            <div class="current-price">
                                {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                            </div>
                            <div class="price-info">
                                <span class="old-price">{{ number_format($produit->prix * 1.2, 0, ',', ' ') }} FCFA</span>
                                <span class="discount">-20%</span>
                            </div>
                        </div>

                        <!-- Stock & Shipping -->
                        <div class="product-shipping">
                            <div class="shipping-info">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <span class="shipping-title">En stock</span>
                                    <span class="shipping-subtitle">Livraison sous 24-48h</span>
                                </div>
                            </div>
                            <div class="stock-info">
                                <div class="stock-bar">
                                    <div class="stock-progress" style="width: 85%"></div>
                                </div>
                                <span class="stock-text">Il reste {{ rand(10, 100) }} unités</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="product-description">
                            <h3 class="section-title">Description</h3>
                            <div class="description-content">
                                @if($produit->details)
                                    {!! nl2br(e($produit->details)) !!}
                                @else
                                    <p class="no-description">Aucune description disponible pour ce produit.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Specifications -->
                        <div class="product-specs">
                            <h3 class="section-title">Spécifications</h3>
                            <div class="specs-grid">
                                <div class="spec-item">
                                    <span class="spec-label">ID du produit</span>
                                    <span class="spec-value">{{ $produit->id }}</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Date d'ajout</span>
                                    <span class="spec-value">{{ $produit->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Dernière mise à jour</span>
                                    <span class="spec-value">{{ $produit->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Catégorie</span>
                                    <span class="spec-value">Électronique</span>
                                </div>
                                <!-- Ajoutez d'autres spécifications ici -->
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="quick-actions">
                            <a href="{{ route('produits.edit', $produit) }}" class="quick-action-btn primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Modifier le produit
                            </a>
                            <a href="{{ route('produits.index') }}" class="quick-action-btn secondary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Retour au catalogue
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Product Detail Section */
        .product-detail-section {
            min-height: calc(100vh - 200px);
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 2rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Product Detail Card */
        .product-detail-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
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

        /* Product Header */
        .product-header {
            padding: 1.5rem 2rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .product-badges {
            display: flex;
            gap: 0.75rem;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-stock {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-category {
            background: #dbeafe;
            color: #1e40af;
        }

        .product-actions {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .edit-btn {
            background: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
        }

        .edit-btn:hover {
            background: #bfdbfe;
            border-color: #93c5fd;
            transform: translateY(-2px);
        }

        .delete-form {
            margin: 0;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #fecaca;
            border-color: #fca5a5;
            transform: translateY(-2px);
        }

        /* Product Content */
        .product-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            padding: 2rem;
        }

        @media (max-width: 1024px) {
            .product-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        /* Product Gallery */
        .product-gallery {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .main-image {
            aspect-ratio: 1;
            background: #f9fafb;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.02);
        }

        .image-thumbnails {
            display: flex;
            gap: 0.75rem;
            overflow-x: auto;
            padding: 0.5rem 0;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #e5e7eb;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .thumbnail:hover {
            border-color: #3b82f6;
        }

        .thumbnail.active {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .product-meta {
            display: flex;
            gap: 1.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .sku {
            background: #f3f4f6;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .product-title {
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.2;
        }

        /* Product Rating */
        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .stars {
            display: flex;
            gap: 0.125rem;
        }

        .star {
            width: 1.25rem;
            height: 1.25rem;
            color: #e5e7eb;
        }

        .star-filled {
            color: #fbbf24;
        }

        .rating-separator {
            color: #d1d5db;
        }

        .sold-count {
            color: #059669;
            font-weight: 600;
        }

        /* Product Pricing */
        .product-pricing {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .current-price {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
        }

        .price-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .old-price {
            font-size: 1.25rem;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .discount {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 700;
        }

        /* Product Shipping */
        .product-shipping {
            padding: 1.5rem;
            background: #f0f9ff;
            border-radius: 12px;
            border: 1px solid #e0f2fe;
        }

        .shipping-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .shipping-title {
            display: block;
            font-weight: 600;
            color: #111827;
        }

        .shipping-subtitle {
            display: block;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .stock-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .stock-bar {
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .stock-progress {
            height: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .stock-text {
            font-size: 0.875rem;
            color: #6b7280;
            text-align: right;
        }

        /* Description */
        .product-description {
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }

        .description-content {
            color: #4b5563;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .description-content p {
            margin-bottom: 1rem;
        }

        .description-content p:last-child {
            margin-bottom: 0;
        }

        .no-description {
            color: #9ca3af;
            font-style: italic;
        }

        /* Specifications */
        .product-specs {
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        @media (max-width: 640px) {
            .specs-grid {
                grid-template-columns: 1fr;
            }
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: #f9fafb;
            border-radius: 8px;
        }

        .spec-label {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .spec-value {
            font-weight: 600;
            color: #111827;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 1rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .quick-action-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .quick-action-btn.primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
        }

        .quick-action-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        .quick-action-btn.secondary {
            background: white;
            border-color: #e5e7eb;
            color: #4b5563;
        }

        .quick-action-btn.secondary:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-detail-section {
                padding: 1rem 0;
            }
            
            .product-header {
                padding: 1rem;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .product-actions {
                width: 100%;
            }
            
            .action-btn {
                flex: 1;
                justify-content: center;
            }
            
            .product-content {
                padding: 1rem;
            }
            
            .product-title {
                font-size: 1.5rem;
            }
            
            .current-price {
                font-size: 2rem;
            }
            
            .quick-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .product-badges {
                flex-direction: column;
                width: 100%;
            }
            
            .badge {
                width: 100%;
                justify-content: center;
            }
            
            .product-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .product-rating {
                flex-wrap: wrap;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image thumbnail selection
            const thumbnails = document.querySelectorAll('.thumbnail');
            const mainImage = document.getElementById('mainImage');
            
            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    // Remove active class from all thumbnails
                    thumbnails.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked thumbnail
                    this.classList.add('active');
                    
                    // Update main image
                    const newImage = this.dataset.image;
                    if (newImage) {
                        mainImage.src = newImage;
                        
                        // Add loading effect
                        mainImage.style.opacity = '0.5';
                        setTimeout(() => {
                            mainImage.style.opacity = '1';
                        }, 300);
                    }
                });
            });
            
            // Zoom effect on main image
            mainImage.addEventListener('click', function() {
                this.style.transform = this.style.transform === 'scale(1.5)' ? 'scale(1)' : 'scale(1.5)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            // Animate stock bar
            const stockProgress = document.querySelector('.stock-progress');
            if (stockProgress) {
                setTimeout(() => {
                    stockProgress.style.transition = 'width 1s ease';
                }, 500);
            }
            
            // Animate price on load
            const currentPrice = document.querySelector('.current-price');
            if (currentPrice) {
                currentPrice.style.transform = 'scale(1.1)';
                currentPrice.style.transition = 'transform 0.3s ease';
                
                setTimeout(() => {
                    currentPrice.style.transform = 'scale(1)';
                }, 300);
            }
            
            // Confirmation for delete
            const deleteForm = document.querySelector('.delete-form');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Create custom confirmation modal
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
                            border-radius: 16px;
                            max-width: 400px;
                            width: 90%;
                            animation: slideUp 0.3s ease;
                        ">
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <div style="
                                    width: 64px;
                                    height: 64px;
                                    background: #fee2e2;
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 1rem;
                                ">
                                    <svg style="width: 32px; height: 32px; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.98-.833-2.732 0L4.218 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                </div>
                                <h3 style="font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: 0.5rem;">
                                    Confirmer la suppression
                                </h3>
                                <p style="color: #6b7280; margin-bottom: 0;">
                                    Êtes-vous sûr de vouloir supprimer "{{ $produit->nom }}" ?
                                </p>
                            </div>
                            <div style="display: flex; gap: 1rem;">
                                <button id="cancelDelete" style="
                                    flex: 1;
                                    padding: 0.875rem;
                                    background: #f3f4f6;
                                    border: 2px solid #e5e7eb;
                                    border-radius: 10px;
                                    color: #4b5563;
                                    font-weight: 600;
                                    cursor: pointer;
                                    transition: all 0.3s ease;
                                ">
                                    Annuler
                                </button>
                                <button id="confirmDelete" style="
                                    flex: 1;
                                    padding: 0.875rem;
                                    background: #dc2626;
                                    border: none;
                                    border-radius: 10px;
                                    color: white;
                                    font-weight: 600;
                                    cursor: pointer;
                                    transition: all 0.3s ease;
                                ">
                                    Supprimer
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
                    
                    // Handle cancel
                    modal.querySelector('#cancelDelete').addEventListener('click', function() {
                        modal.style.animation = 'fadeOut 0.3s ease';
                        setTimeout(() => {
                            modal.remove();
                            style.remove();
                        }, 300);
                    });
                    
                    // Handle confirm
                    modal.querySelector('#confirmDelete').addEventListener('click', function() {
                        deleteForm.submit();
                    });
                    
                    // Close modal on background click
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            modal.querySelector('#cancelDelete').click();
                        }
                    });
                });
            }
            
            // Add fade in animation
            const productCard = document.querySelector('.product-detail-card');
            if (productCard) {
                productCard.style.animationDelay = '0.1s';
            }
        });
    </script>
</x-app-layout>