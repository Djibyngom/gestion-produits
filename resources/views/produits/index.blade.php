<x-app-layout>
    <x-slot name="header">
        <div class="header-container">
            <!-- Gradient Background avec effets -->
            <div class="header-gradient"></div>
            
            <div class="header-content">
                <!-- Logo et Titre avec animation -->
                <div class="flex items-center gap-4 group cursor-pointer">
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
                        <div class="logo-pulse"></div>
                    </div>
                    
                    <div class="flex flex-col">
                        <div class="flex items-center gap-3">
                            <h1 class="header-title">
                                {{ __('Mon Catalogue') }}
                            </h1>
                            <span class="badge-new">Nouveau</span>
                        </div>
                        <div class="header-subtitle">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Gérez vos produits en temps réel
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stats et Actions -->
                <div class="header-stats">
                    <!-- Statistiques -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">{{ $produits->total() }}</div>
                                <div class="stat-label">Produits total</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">{{ rand(85, 98) }}%</div>
                                <div class="stat-label">En stock</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">{{ number_format(rand(500000, 2000000), 0, ',', ' ') }} F</div>
                                <div class="stat-label">Valeur stock</div>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton d'action principal -->
                    <div class="header-action">
                        <a href="{{ route('produits.create') }}" class="action-button">
                            <span class="button-content">
                                <svg class="button-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span class="button-text">Nouveau produit</span>
                            </span>
                            <span class="button-glow"></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Navigation tabs -->
            <div class="header-tabs">
                <nav class="tabs-container">
                    <a href="#" class="tab-item active">
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Tous les produits</span>
                    </a>
                    
                    <a href="#" class="tab-item">
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>En stock</span>
                    </a>
                    
                    <a href="#" class="tab-item">
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Promotions</span>
                        <span class="tab-badge">3</span>
                    </a>
                    
                    <a href="#" class="tab-item">
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        <span>Analytics</span>
                    </a>
                </nav>
            </div>
        </div>

        <style>
            .header-container {
                position: relative;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
                align-items: flex-start;
                gap: 2rem;
                flex-wrap: wrap;
            }

            /* Logo et Titre */
            .logo-container {
                position: relative;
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
                position: relative;
                z-index: 2;
            }

            .logo-icon:hover {
                transform: rotate(10deg) scale(1.1);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            }

            .logo-svg {
                width: 36px;
                height: 36px;
            }

            .logo-pulse {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 16px;
                animation: pulse 2s infinite;
                z-index: 1;
            }

            @keyframes pulse {
                0% { transform: scale(1); opacity: 0.7; }
                50% { transform: scale(1.05); opacity: 0.4; }
                100% { transform: scale(1); opacity: 0.7; }
            }

            .header-title {
                font-size: 2rem;
                font-weight: 900;
                background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                letter-spacing: -0.5px;
                margin: 0;
            }

            .badge-new {
                background: linear-gradient(135deg, #ff6b35 0%, #ff4b1f 100%);
                color: white;
                font-size: 0.75rem;
                font-weight: 800;
                padding: 4px 12px;
                border-radius: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
                box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
                animation: bounce 2s infinite;
            }

            @keyframes bounce {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-4px); }
            }

            .header-subtitle {
                margin-top: 0.5rem;
                color: rgba(255, 255, 255, 0.9);
                font-size: 0.95rem;
                font-weight: 500;
            }

            /* Statistiques */
            .header-stats {
                display: flex;
                align-items: center;
                gap: 2rem;
            }

            .stats-grid {
                display: flex;
                gap: 1rem;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 1rem;
                border-radius: 16px;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .stat-card {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.75rem 1rem;
                min-width: 140px;
                transition: all 0.3s ease;
                cursor: pointer;
                border-radius: 12px;
            }

            .stat-card:hover {
                background: rgba(255, 255, 255, 0.15);
                transform: translateY(-2px);
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .stat-icon svg {
                width: 20px;
                height: 20px;
                color: white;
            }

            .stat-content {
                display: flex;
                flex-direction: column;
            }

            .stat-value {
                font-size: 1.25rem;
                font-weight: 800;
                color: white;
                line-height: 1.2;
            }

            .stat-label {
                font-size: 0.75rem;
                color: rgba(255, 255, 255, 0.8);
                font-weight: 500;
            }

            /* Bouton d'action */
            .header-action {
                position: relative;
            }

            .action-button {
                display: inline-block;
                background: linear-gradient(135deg, #ff6b35 0%, #ff4b1f 100%);
                color: white;
                padding: 0;
                border: none;
                border-radius: 16px;
                font-weight: 700;
                text-decoration: none;
                overflow: hidden;
                position: relative;
                transition: all 0.3s ease;
                box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
            }

            .action-button:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 30px rgba(255, 107, 53, 0.4);
            }

            .button-content {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 1rem 1.5rem;
                position: relative;
                z-index: 2;
            }

            .button-icon {
                width: 20px;
                height: 20px;
            }

            .button-text {
                font-size: 1rem;
                letter-spacing: 0.5px;
            }

            .button-glow {
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
                transition: left 0.7s ease;
            }

            .action-button:hover .button-glow {
                left: 100%;
            }

            /* Navigation tabs */
            .header-tabs {
                margin-top: 2rem;
                position: relative;
                z-index: 10;
            }

            .tabs-container {
                display: flex;
                gap: 0.5rem;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 0.5rem;
                border-radius: 14px;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .tab-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1.25rem;
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                border-radius: 10px;
                font-weight: 600;
                font-size: 0.9rem;
                transition: all 0.3s ease;
                position: relative;
            }

            .tab-item:hover {
                color: white;
                background: rgba(255, 255, 255, 0.15);
            }

            .tab-item.active {
                color: white;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            }

            .tab-icon {
                width: 18px;
                height: 18px;
            }

            .tab-badge {
                position: absolute;
                top: -6px;
                right: -6px;
                background: #ff4757;
                color: white;
                font-size: 0.7rem;
                font-weight: 800;
                width: 20px;
                height: 20px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Responsive */
            @media (max-width: 1200px) {
                .header-content {
                    flex-direction: column;
                    gap: 1.5rem;
                }
                
                .header-stats {
                    width: 100%;
                    justify-content: space-between;
                }
                
                .stats-grid {
                    flex-wrap: wrap;
                }
            }

            @media (max-width: 768px) {
                .header-container {
                    padding: 1rem;
                    border-radius: 0 0 20px 20px;
                }
                
                .header-title {
                    font-size: 1.5rem;
                }
                
                .stats-grid {
                    flex-direction: column;
                    width: 100%;
                }
                
                .stat-card {
                    min-width: auto;
                    width: 100%;
                }
                
                .header-stats {
                    flex-direction: column;
                    gap: 1rem;
                }
                
                .action-button {
                    width: 100%;
                    justify-content: center;
                }
                
                .tabs-container {
                    overflow-x: auto;
                    padding: 0.5rem;
                }
                
                .tab-item {
                    white-space: nowrap;
                }
            }

            @media (max-width: 480px) {
                .header-title {
                    font-size: 1.25rem;
                }
                
                .logo-container {
                    width: 50px;
                    height: 50px;
                }
                
                .logo-svg {
                    width: 28px;
                    height: 28px;
                }
                
                .stat-value {
                    font-size: 1rem;
                }
                
                .button-content {
                    padding: 0.875rem 1rem;
                }
            }
        </style>
    </x-slot>

    <div class="py-8 bg-gradient-to-b from-gray-50 to-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 notification-success animate-slide-in">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <div class="notification-icon">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="notification-title">{{ session('success') }}</p>
                            <p class="notification-subtitle">Opération réussie</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Search & Filter Bar -->
            <div class="search-filter-bar">
                <!-- Advanced Search -->
                <div class="search-container">
                    <div class="relative flex-1">
                        <div class="search-icon">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="search" 
                               id="searchInput"
                               placeholder="Rechercher un produit, catégorie, marque..." 
                               class="search-input">
                        <div class="search-actions">
                            <button class="search-action-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                Avancé
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button class="view-btn" data-view="list">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                        </button>
                    </div>
                    
                    <a href="{{ route('produits.create') }}" class="add-product-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Ajouter un produit</span>
                    </a>
                </div>
            </div>

            <!-- Quick Filters -->
            <div class="quick-filters">
                <div class="filter-tags">
                    <span class="filter-tag active">Tous ({{ $produits->total() }})</span>
                    <span class="filter-tag">En stock <span class="filter-count">{{ rand(15, 25) }}</span></span>
                    <span class="filter-tag">Promotions <span class="filter-count">3</span></span>
                    <span class="filter-tag">Rupture <span class="filter-count">{{ rand(1, 5) }}</span></span>
                    <span class="filter-tag">Nouveaux <span class="filter-count">{{ rand(3, 8) }}</span></span>
                </div>
                <button class="filter-sort">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                    </svg>
                    Trier
                </button>
            </div>

            <!-- Grille de Produits -->
            <div id="productsGrid" class="produit-cards grid-view">
                @forelse($produits as $produit)
                    <div class="product-card" data-product-id="{{ $produit->id }}">
                        <!-- Image avec overlay -->
                        <div class="product-image-container">
                            <div class="product-badges">
                                <span class="badge badge-promo">-20%</span>
                                <span class="badge badge-new">Nouveau</span>
                            </div>
                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                 alt="{{ $produit->nom }}" 
                                 class="product-image">
                            <div class="image-overlay">
                                <div class="overlay-actions">
                                    <button class="overlay-btn quick-view" data-id="{{ $produit->id }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Aperçu
                                    </button>
                                    <button class="overlay-btn favorite" data-id="{{ $produit->id }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Détails du produit -->
                        <div class="product-details">
                            <div class="product-category">Électronique</div>
                            <h3 class="product-title">{{ $produit->nom }}</h3>
                            
                            <!-- Rating -->
                            <div class="product-rating">
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="star {{ $i <= 4 ? 'star-filled' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="rating-count">({{ rand(50, 500) }})</span>
                            </div>

                            <!-- Prix -->
                            <div class="product-pricing">
                                <div class="price-main">
                                    <span class="current-price">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                    <span class="old-price">{{ number_format($produit->prix * 1.2, 0, ',', ' ') }} FCFA</span>
                                </div>
                                <div class="price-percentage">-20%</div>
                            </div>

                            <!-- Stock & Status -->
                            <div class="product-status">
                                <span class="status in-stock">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    En stock
                                </span>
                                <span class="stock-count">{{ rand(10, 100) }} unités</span>
                            </div>

                            <!-- Actions -->
                            <div class="product-actions">
                                <a href="{{ route('produits.show', $produit) }}" class="action-btn btn-view">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Détails
                                </a>
                                
                                <a href="{{ route('produits.edit', $produit) }}" class="action-btn btn-edit">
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
                                    <button type="submit" class="action-btn btn-delete" title="Supprimer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- État vide -->
                    <div class="empty-state-container">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                            </div>
                            <h3 class="empty-state-title">Votre catalogue est vide</h3>
                            <p class="empty-state-description">
                                Commencez à développer votre business en ajoutant vos premiers produits.
                            </p>
                            <a href="{{ route('produits.create') }}" class="empty-state-button">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Ajouter votre premier produit
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($produits->hasPages())
                <div class="pagination-section">
                    <div class="pagination-info">
                        <p>
                            Affichage de <span class="highlight">{{ $produits->firstItem() }}</span> 
                            à <span class="highlight">{{ $produits->lastItem() }}</span> 
                            sur <span class="highlight">{{ $produits->total() }}</span> produits
                        </p>
                    </div>
                    
                    <nav class="pagination-nav">
                        {{ $produits->links() }}
                    </nav>
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Animations */
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }

        /* Notification */
        .notification-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-left: 4px solid #10b981;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.1);
        }

        .notification-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .notification-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 0.25rem;
        }

        .notification-subtitle {
            font-size: 0.875rem;
            color: #047857;
        }

        /* Search & Filter Bar */
        .search-filter-bar {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f1f1;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .search-container {
            flex: 1;
            min-width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .search-actions {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .search-action-btn {
            background: #f3f4f6;
            color: #4b5563;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-action-btn:hover {
            background: #e5e7eb;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .view-toggle {
            display: flex;
            gap: 0.5rem;
            background: #f3f4f6;
            padding: 0.5rem;
            border-radius: 10px;
        }

        .view-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s;
        }

        .view-btn.active {
            background: white;
            color: #3b82f6;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .add-product-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
        }

        .add-product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        /* Quick Filters */
        .quick-filters {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1rem 0;
        }

        .filter-tags {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-tag {
            padding: 0.5rem 1rem;
            background: #f3f4f6;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-tag.active {
            background: #3b82f6;
            color: white;
        }

        .filter-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.125rem 0.5rem;
            border-radius: 10px;
            font-size: 0.75rem;
        }

        .filter-sort {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-sort:hover {
            border-color: #d1d5db;
            background: #f9fafb;
        }

        /* Product Cards */
        .produit-cards {
            display: grid;
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .grid-view {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .list-view {
            grid-template-columns: 1fr;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f0f0f0;
            animation: fadeIn 0.5s ease-out;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        /* Product Image */
        .product-image-container {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-badges {
            position: absolute;
            top: 1rem;
            left: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            z-index: 10;
        }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            display: inline-block;
        }

        .badge-promo {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .badge-new {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(0, 0, 0, 0.7));
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 1.5rem;
        }

        .product-card:hover .image-overlay {
            opacity: 1;
        }

        .overlay-actions {
            display: flex;
            gap: 0.5rem;
        }

        .overlay-btn {
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #111827;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .overlay-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .overlay-btn.favorite {
            width: 48px;
            justify-content: center;
            padding: 0.75rem;
        }

        /* Product Details */
        .product-details {
            padding: 1.5rem;
        }

        .product-category {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .stars {
            display: flex;
            gap: 0.125rem;
        }

        .star {
            width: 1rem;
            height: 1rem;
            color: #e5e7eb;
        }

        .star-filled {
            color: #fbbf24;
        }

        .rating-count {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .product-pricing {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .price-main {
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .current-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
        }

        .old-price {
            font-size: 1rem;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .price-percentage {
            padding: 0.25rem 0.75rem;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 700;
        }

        .product-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 0.75rem;
            background: #f0f9ff;
            border-radius: 10px;
        }

        .status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status.in-stock {
            color: #059669;
        }

        .stock-count {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Product Actions */
        .product-actions {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 0.75rem;
        }

        .action-btn {
            padding: 0.75rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: 1px solid transparent;
        }

        .btn-view {
            background: #f3f4f6;
            color: #374151;
            border-color: #e5e7eb;
        }

        .btn-view:hover {
            background: #e5e7eb;
            border-color: #d1d5db;
        }

        .btn-edit {
            background: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
        }

        .btn-edit:hover {
            background: #bfdbfe;
            border-color: #93c5fd;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
        }

        .btn-delete:hover {
            background: #fecaca;
            border-color: #fca5a5;
        }

        /* Empty State */
        .empty-state-container {
            grid-column: 1 / -1;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
            border: 2px dashed #e5e7eb;
        }

        .empty-state-icon {
            margin-bottom: 1.5rem;
            color: #d1d5db;
        }

        .empty-state-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 0.75rem;
        }

        .empty-state-description {
            color: #6b7280;
            font-size: 1rem;
            max-width: 400px;
            margin: 0 auto 2rem;
            line-height: 1.6;
        }

        .empty-state-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.2);
        }

        .empty-state-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        /* Pagination */
        .pagination-section {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            padding: 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        @media (min-width: 768px) {
            .pagination-section {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .pagination-info {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .highlight {
            font-weight: 700;
            color: #111827;
        }

        .pagination-nav .pagination {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .pagination-nav .page-item .page-link {
            min-width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            background: white;
            color: #4b5563;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .pagination-nav .page-item.active .page-link {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .pagination-nav .page-item .page-link:hover:not(.active) {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        /* List View */
        .list-view .product-card {
            display: grid;
            grid-template-columns: 200px 1fr;
        }

        .list-view .product-image-container {
            height: 100%;
        }

        .list-view .product-details {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .grid-view {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .search-filter-bar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .quick-actions {
                justify-content: space-between;
            }
            
            .grid-view {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .list-view .product-card {
                grid-template-columns: 1fr;
            }
            
            .product-actions {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .grid-view {
                grid-template-columns: 1fr;
            }
            
            .filter-tags {
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
            
            .quick-filters {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .filter-sort {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .empty-state {
                padding: 3rem 1rem;
            }
            
            .empty-state-title {
                font-size: 1.25rem;
            }
            
            .empty-state-button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // View Toggle
            const viewButtons = document.querySelectorAll('.view-btn');
            const productsGrid = document.getElementById('productsGrid');
            
            viewButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    viewButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    if (this.dataset.view === 'list') {
                        productsGrid.classList.remove('grid-view');
                        productsGrid.classList.add('list-view');
                    } else {
                        productsGrid.classList.remove('list-view');
                        productsGrid.classList.add('grid-view');
                    }
                });
            });
            
            // Search Functionality
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const productCards = document.querySelectorAll('.product-card');
                    
                    productCards.forEach(card => {
                        const title = card.querySelector('.product-title').textContent.toLowerCase();
                        const category = card.querySelector('.product-category').textContent.toLowerCase();
                        
                        if (title.includes(searchTerm) || category.includes(searchTerm)) {
                            card.style.display = 'block';
                            card.style.animation = 'fadeIn 0.3s ease-out';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }
            
            // Filter Tags
            const filterTags = document.querySelectorAll('.filter-tag');
            filterTags.forEach(tag => {
                tag.addEventListener('click', function() {
                    filterTags.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Ici vous pouvez ajouter la logique de filtrage
                    // Par exemple, filtrer par statut de stock, promotions, etc.
                });
            });
            
            // Quick View
            const quickViewButtons = document.querySelectorAll('.quick-view');
            quickViewButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.id;
                    // Ici vous pouvez ajouter une modal de vue rapide
                    alert(`Vue rapide du produit ID: ${productId}`);
                });
            });
            
            // Favorite Button
            const favoriteButtons = document.querySelectorAll('.favorite');
            favoriteButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const isActive = this.classList.contains('active');
                    
                    if (isActive) {
                        this.innerHTML = `
                            <svg class="w-5 h-5" fill="#ef4444" stroke="#ef4444" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        `;
                    } else {
                        this.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        `;
                    }
                });
            });
            
            // Animate cards on load
            const cards = document.querySelectorAll('.product-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.05}s`;
            });
            
            // Pagination hover effects
            const pageLinks = document.querySelectorAll('.page-link');
            pageLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    if (!this.parentElement.classList.contains('active')) {
                        this.style.transform = 'translateY(-2px)';
                    }
                });
                
                link.addEventListener('mouseleave', function() {
                    if (!this.parentElement.classList.contains('active')) {
                        this.style.transform = 'translateY(0)';
                    }
                });
            });
        });
    </script>
</x-app-layout>