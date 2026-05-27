<?php
$pageTitle = "Home";
require_once 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <canvas id="hero-network-canvas" class="network-canvas"></canvas>
    <div class="hero-glow-1"></div>
    <div class="hero-glow-2"></div>
    <div class="decor-stripes"></div>
    <div class="decor-diagonal-line"></div>
    
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="hero-subtitle">Industrial Excellence</span>
            <h1>High-Strength <span class="accent-gradient">RCC Products</span> & Sustainable <span class="accent-gradient">Scrap Solutions</span></h1>
            <p>We are a leading manufacturing and recycling firm, delivering heavy-duty precast concrete components alongside eco-friendly scrap collection, management, and recycling services.</p>
            <div class="hero-actions">
                <a href="rcc.php" class="btn btn-rcc"><i class="fa-solid fa-trowel-bricks"></i> RCC Products</a>
                <a href="contact.php" class="btn btn-scrap"><i class="fa-solid fa-recycle"></i> Sell Scrap</a>
                <a href="about.php" class="btn btn-outline">Our Story</a>
            </div>
        </div>
        
        <div class="hero-visual">
            <svg viewBox="0 0 620 540" class="triangle-svg">
                <defs>
                    <pattern id="pic-hume-pipe" x="0" y="0" width="1" height="1" patternContentUnits="objectBoundingBox">
                        <image href="images/hume_pipe.jpg" preserveAspectRatio="xMidYMid slice" width="1" height="1"/>
                    </pattern>
                    <pattern id="pic-metal-scrap" x="0" y="0" width="1" height="1" patternContentUnits="objectBoundingBox">
                        <image href="images/metal_scrap.png" preserveAspectRatio="xMidYMid slice" width="1" height="1"/>
                    </pattern>
                    <pattern id="pic-kerbstone" x="0" y="0" width="1" height="1" patternContentUnits="objectBoundingBox">
                        <image href="images/kerbstone.jpg" preserveAspectRatio="xMidYMid slice" width="1" height="1"/>
                    </pattern>
                    <pattern id="pic-wire-scrap" x="0" y="0" width="1" height="1" patternContentUnits="objectBoundingBox">
                        <image href="images/wire_scrap.png" preserveAspectRatio="xMidYMid slice" width="1" height="1"/>
                    </pattern>
                    
                    <filter id="tri-shadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="8" dy="12" stdDeviation="10" flood-color="#020617" flood-opacity="0.6"/>
                    </filter>
                </defs>

                <!-- Background White Circle behind triangles -->
                <circle cx="270" cy="370" r="140" fill="rgba(255, 255, 255, 0.04)" stroke="rgba(255, 255, 255, 0.22)" stroke-width="2" />
                <circle cx="270" cy="370" r="165" fill="none" stroke="rgba(255, 255, 255, 0.1)" stroke-width="1" />

                <!-- Background Horizontal Stripes (Pyramid slanted lines on the left of yellow triangle) -->
                <g stroke="rgba(255, 255, 255, 0.25)" stroke-width="3.5" stroke-linecap="round">
                    <line x1="280" y1="20" x2="360" y2="20" />
                    <line x1="250" y1="38" x2="360" y2="38" />
                    <line x1="220" y1="56" x2="360" y2="56" />
                    <line x1="190" y1="74" x2="360" y2="74" />
                    <line x1="160" y1="92" x2="360" y2="92" />
                    <line x1="130" y1="110" x2="360" y2="110" />
                    <line x1="100" y1="128" x2="360" y2="128" />
                    <line x1="70" y1="146" x2="360" y2="146" />
                    <line x1="100" y1="164" x2="360" y2="164" />
                    <line x1="130" y1="182" x2="360" y2="182" />
                    <line x1="160" y1="200" x2="360" y2="200" />
                    <line x1="190" y1="218" x2="360" y2="218" />
                    <line x1="220" y1="236" x2="360" y2="236" />
                    <line x1="250" y1="254" x2="360" y2="254" />
                    <line x1="280" y1="272" x2="360" y2="272" />
                </g>

                <!-- Background Decor Slanted Lines -->
                <g stroke="rgba(255, 255, 255, 0.18)" stroke-width="2" stroke-linecap="round">
                    <line x1="0" y1="360" x2="600" y2="500" />
                </g>

                <!-- Honeycomb Hexagonal outlines at bottom-right (in themed red/blue tones) -->
                <g stroke="rgba(96, 165, 250, 0.45)" stroke-width="1.8" fill="none" class="svg-decor-hexagons">
                    <!-- Hexagon 1 -->
                    <polygon points="380,390 401,402.5 401,427.5 380,440 359,427.5 359,402.5" />
                    <!-- Hexagon 2 -->
                    <polygon points="422,365 443,377.5 443,402.5 422,415 401,402.5 401,377.5" />
                    <!-- Hexagon 3 -->
                    <polygon points="422,415 443,427.5 443,452.5 422,465 401,452.5 401,427.5" />
                    <!-- Hexagon 4 -->
                    <polygon points="464,390 485,402.5 485,427.5 464,440 443,427.5 443,402.5" />
                    <!-- Hexagon 5 -->
                    <polygon points="464,440 485,452.5 485,477.5 464,490 443,477.5 443,452.5" />
                    <!-- Hexagon 6 -->
                    <polygon points="506,415 527,427.5 527,452.5 506,465 485,452.5 485,477.5" />
                    
                    <!-- Center dots -->
                    <circle cx="380" cy="415" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                    <circle cx="422" cy="390" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                    <circle cx="422" cy="440" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                    <circle cx="464" cy="415" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                    <circle cx="464" cy="465" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                    <circle cx="506" cy="440" r="2.8" fill="rgba(96, 165, 250, 0.75)" stroke="none" />
                </g>

                <!-- Double Chevrons pointing down (at bottom-left) in theme red -->
                <g stroke="#f43f5e" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round" opacity="0.9" class="svg-decor-arrows">
                    <polyline points="100,430 110,440 120,430" />
                    <polyline points="100,442 110,452 120,442" />
                </g>

                <!-- Floating intersecting right-pointing triangles -->
                
                <!-- Triangle 1: Hume Pipe (Top Right - RCC Blue themed) -->
                <polygon points="360,30 600,190 360,350" fill="url(#pic-hume-pipe)" stroke="#ffffff" stroke-width="7" filter="url(#tri-shadow)" class="tri-shape tri-yellow"/>
                
                <!-- Triangle 2: Metal Scrap (Small, upper-left of cluster - Scrap Red themed) -->
                <polygon points="290,140 400,200 290,260" fill="url(#pic-metal-scrap)" stroke="#ffffff" stroke-width="5" filter="url(#tri-shadow)" class="tri-shape tri-green-small"/>

                <!-- Triangle 3: Kerbstones (Medium, center-left - RCC Blue themed) -->
                <polygon points="200,160 440,285 200,410" fill="url(#pic-kerbstone)" stroke="#ffffff" stroke-width="7" filter="url(#tri-shadow)" class="tri-shape tri-green-medium"/>
                
                <!-- Triangle 4: Wire Scrap (Medium-large, bottom-right of center - Scrap Red themed) -->
                <polygon points="280,290 480,390 280,490" fill="url(#pic-wire-scrap)" stroke="#ffffff" stroke-width="7" filter="url(#tri-shadow)" class="tri-shape tri-blue"/>
            </svg>
        </div>
    </div>
    
    <!-- Curved Bottom Separator -->
    <div class="hero-separator">
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
            <path d="M0,80 Q720,20 1440,80 L1440,100 L0,100 Z" fill="var(--color-bg-alt)"></path>
        </svg>
    </div>
</section>

<!-- Core Divisions Section -->
<section class="section-alt" id="divisions-section">
    <div class="container">
        <div style="text-align: center; display: flex; flex-direction: column; align-items: center;">
            <span class="section-subtitle subtitle-scrap">What We Do</span>
            <h2 class="section-title">Explore Our Two Specialized Divisions</h2>
            <p class="section-desc">Serving construction, civil engineering, and manufacturing sectors with reliable infrastructure products and sustainable recycling services.</p>
        </div>
        
        <div class="division-split">
            <!-- Scrap Division Card -->
            <div class="division-card scrap-div reveal-on-scroll" id="scrap-section">
                <div class="div-header">
                    <span class="div-badge">Recycling Division</span>
                    <i class="fa-solid fa-recycle div-icon"></i>
                </div>
                <h3 class="div-title">Industrial & Commercial Scrap Services</h3>
                <p class="div-desc">We purchase structural steel, copper wiring, aluminum fixtures, and industrial machinery scraps at the highest market valuation rates. Our eco-friendly facility processes metal scraps efficiently.</p>
                <ul class="div-list">
                    <li><i class="fa-solid fa-circle-check"></i> Ferrous Scrap (Iron, Casting, Heavy Structural Steel)</li>
                    <li><i class="fa-solid fa-circle-check"></i> Non-Ferrous Scrap (Copper, Aluminum, Brass, Cables)</li>
                    <li><i class="fa-solid fa-circle-check"></i> Industrial Demolition & Scrap Clearance Services</li>
                    <li><i class="fa-solid fa-circle-check"></i> Instant weighing and immediate payments</li>
                </ul>
                <a href="contact.php?interest=scrap" class="btn btn-scrap">Inquire For Scrap Sell <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <!-- RCC Division Card -->
            <div class="division-card rcc-div reveal-on-scroll reveal-delay-1" id="rcc-section">
                <div class="div-header">
                    <span class="div-badge">Manufacturing Division</span>
                    <i class="fa-solid fa-industry div-icon"></i>
                </div>
                <h3 class="div-title">Reinforced Cement Concrete (RCC)</h3>
                <p class="div-desc">We manufacture IS-code compliant precast concrete products designed to handle immense structural loads and stand the test of time. Ideal for sewerage, drainage, and infrastructure layouts.</p>
                <ul class="div-list">
                    <li><i class="fa-solid fa-circle-check"></i> NP2/NP3/NP4 Class RCC Hume Pipes</li>
                    <li><i class="fa-solid fa-circle-check"></i> Precast RCC Modular Boundary Fences</li>
                    <li><i class="fa-solid fa-circle-check"></i> RCC Manhole Cover plates & Gully Chambers</li>
                    <li><i class="fa-solid fa-circle-check"></i> Highly robust cement structural molds</li>
                </ul>
                <a href="rcc.php" class="btn btn-rcc">View RCC Catalog <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Popular Products Section -->
<section style="border-top: 1px solid var(--color-border); background-color: var(--color-bg);">
    <div class="container">
        <div style="text-align: center; display: flex; flex-direction: column; align-items: center;">
            <span class="section-subtitle subtitle-scrap">Catalog Highlights</span>
            <h2 class="section-title">Popular Products</h2>
            <p class="section-desc">Explore our top selling concrete precast fabrications and commercial recyclable waste scrap categories.</p>
        </div>

        <div class="rcc-grid">
            <!-- Product 1: Concrete Septic Tank -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/septic_tank.png" alt="Concrete Septic Tank" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">Concrete Septic Tank</h3>
                    <p class="product-desc">Heavy-duty precast cylindrical 3000 Ltr septic tanks designed for sewage waste management and long durability.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 1,500 / Unit</span></div>
                        <div class="spec-row"><span class="spec-label">Minimum Order:</span><span class="spec-val">10 Units</span></div>
                        <div class="spec-row"><span class="spec-label">Category:</span><span class="spec-val">RCC Precast</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=rcc&product=Concrete-Septic-Tank" class="btn btn-rcc" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 2: Compound Wall -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/compound_wall.png" alt="Compound Wall Contractors" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">Compound Wall Contracting</h3>
                    <p class="product-desc">Modular precast boundary walls fencing slabs installation for industrial facilities, compounds, and housing estates.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 90 / Sq.ft</span></div>
                        <div class="spec-row"><span class="spec-label">Service Scope:</span><span class="spec-val">Fencing & Columns</span></div>
                        <div class="spec-row"><span class="spec-label">Category:</span><span class="spec-val">RCC Contracting</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=rcc&product=Compound-Wall-Contracting" class="btn btn-scrap" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 3: Recyclable Paper Scrap -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/paper_scrap.png" alt="Recyclable Paper Scrap" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">Recyclable Paper Scrap</h3>
                    <p class="product-desc">Industrial grade sorted paper waste, compressed corrugated cardboard, and bulk press printing office scraps.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 12 / Kg</span></div>
                        <div class="spec-row"><span class="spec-label">Minimum Order:</span><span class="spec-val">2,000 Kg</span></div>
                        <div class="spec-row"><span class="spec-label">Category:</span><span class="spec-val">Paper Recycling</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=scrap&product=Paper-Scrap" class="btn btn-rcc" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 4: Recyclable PVC Electric Wire Scrap -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/wire_scrap.png" alt="Recyclable PVC Electric Wire Scrap" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">PVC Electric Wire Scrap</h3>
                    <p class="product-desc">High recovery electric cable copper scrap, sorting wire bundles, and aluminum wires sheathed in PVC insulation.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 180 – ₹ 600 / Kg</span></div>
                        <div class="spec-row"><span class="spec-label">Valuation:</span><span class="spec-val">Based on metal recovery %</span></div>
                        <div class="spec-row"><span class="spec-label">Category:</span><span class="spec-val">Cable Metal Scrap</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=scrap&product=Electric-Wire-Scrap" class="btn btn-scrap" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 5: Recyclable Cast Iron Rail Scrap -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/rail_scrap.png" alt="Recyclable Cast Iron Rail Scrap" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">Cast Iron Rail Scrap</h3>
                    <p class="product-desc">Heavy-duty solid cast iron rail track scrap segments, highly graded and sorted for steel manufacturing plants.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 30 / Kg</span></div>
                        <div class="spec-row"><span class="spec-label">Material:</span><span class="spec-val">Cast Iron</span></div>
                        <div class="spec-row"><span class="spec-label">Physical State:</span><span class="spec-val">Solid Track Sections</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=scrap&product=Cast-Iron-Rail-Scrap" class="btn btn-rcc" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>

            <!-- Product 6: Recyclable Stainless Steel Scrap -->
            <div class="rcc-product-card">
                <div style="height: 220px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-alt);">
                    <img src="images/stainless_scrap.png" alt="Recyclable Stainless Steel Scrap" style="height: 100%; width: 100%; object-fit: cover;">
                </div>
                <div class="product-body">
                    <h3 class="product-title">Stainless Steel Scrap</h3>
                    <p class="product-desc">Premium clean recyclable stainless steel scraps, turnings, and solid sheets from fabrication workshops.</p>
                    <div class="product-specs">
                        <div class="spec-row"><span class="spec-label">Price Rate:</span><span class="spec-val">₹ 140 / Kg</span></div>
                        <div class="spec-row"><span class="spec-label">Material Grade:</span><span class="spec-val">SS 304 / SS 316</span></div>
                        <div class="spec-row"><span class="spec-label">Physical State:</span><span class="spec-val">Solid Shavings & Solids</span></div>
                    </div>
                    <div class="product-footer">
                        <a href="contact.php?interest=scrap&product=Stainless-Steel-Scrap" class="btn btn-scrap" style="width: 100%;"><i class="fa-solid fa-message"></i> Enquire Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section>
    <div class="container">
        <div style="text-align: center; display: flex; flex-direction: column; align-items: center;">
            <span class="section-subtitle subtitle-rcc">Our Strengths</span>
            <h2 class="section-title">Why Partner With RS Enterprises?</h2>
            <p class="section-desc">We combine raw material recycling expertise with advanced manufacturing to provide seamless, end-to-end industrial services.</p>
        </div>
        
        <div class="why-grid">
            <!-- Card 1 -->
            <div class="flip-card theme-blue reveal-on-scroll">
                <div class="flip-card-inner">
                    <!-- Front -->
                    <div class="flip-card-front">
                        <div class="why-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3 class="why-title">Certified Quality</h3>
                        <span class="flip-hint">Hover to read <i class="fa-solid fa-arrow-rotate-right"></i></span>
                    </div>
                    <!-- Back -->
                    <div class="flip-card-back">
                        <h3 class="why-title text-accent-rcc">Certified Quality</h3>
                        <p class="why-desc">Our RCC items strictly follow national grade standards, ensuring heavy load capacities and decades of durability.</p>
                        <a href="rcc.php" class="btn-link">View Standards <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="flip-card theme-red reveal-on-scroll reveal-delay-1">
                <div class="flip-card-inner">
                    <!-- Front -->
                    <div class="flip-card-front">
                        <div class="why-icon">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <h3 class="why-title">Eco-Friendly</h3>
                        <span class="flip-hint">Hover to read <i class="fa-solid fa-arrow-rotate-right"></i></span>
                    </div>
                    <!-- Back -->
                    <div class="flip-card-back">
                        <h3 class="why-title text-accent-scrap">Eco-Friendly</h3>
                        <p class="why-desc">We contribute directly to reducing metal mining footprints by diverting thousands of tons of metal scrap into smelting recycling streams.</p>
                        <a href="about.php" class="btn-link">Our Sustainability <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="flip-card theme-blue reveal-on-scroll reveal-delay-2">
                <div class="flip-card-inner">
                    <!-- Front -->
                    <div class="flip-card-front">
                        <div class="why-icon">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <h3 class="why-title">Swift Logistics</h3>
                        <span class="flip-hint">Hover to read <i class="fa-solid fa-arrow-rotate-right"></i></span>
                    </div>
                    <!-- Back -->
                    <div class="flip-card-back">
                        <h3 class="why-title text-accent-rcc">Swift Logistics</h3>
                        <p class="why-desc">Equipped with heavy crane loaders and a logistics fleet, we guarantee on-time delivery of bulky concrete products and scrap retrieval.</p>
                        <a href="contact.php" class="btn-link">Request Delivery <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="flip-card theme-red reveal-on-scroll reveal-delay-3">
                <div class="flip-card-inner">
                    <!-- Front -->
                    <div class="flip-card-front">
                        <div class="why-icon">
                            <i class="fa-solid fa-comments-dollar"></i>
                        </div>
                        <h3 class="why-title">Best Deal Rates</h3>
                        <span class="flip-hint">Hover to read <i class="fa-solid fa-arrow-rotate-right"></i></span>
                    </div>
                    <!-- Back -->
                    <div class="flip-card-back">
                        <h3 class="why-title text-accent-scrap">Best Deal Rates</h3>
                        <p class="why-desc">Get the best current spot-market value rates for your scrap materials with clear and honest digital weighing balances.</p>
                        <a href="contact.php?interest=scrap" class="btn-link">Get Scrap Quote <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Work/Projects Section (Carousel) -->
<section class="work-carousel-section" id="work-section">
    <div class="container">
        <div style="text-align: center; display: flex; flex-direction: column; align-items: center;">
            <span class="section-subtitle subtitle-rcc">On-Site Gallery</span>
            <h2 class="section-title">Our Work Showcase</h2>
            <p class="section-desc">Explore photographs of our latest precast concrete fabrication deliveries and heavy sewage infrastructure projects completed on-site.</p>
        </div>
        
        <div class="carousel-container">
            <button class="carousel-btn carousel-btn-prev" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="carousel-btn carousel-btn-next" aria-label="Next Slide"><i class="fa-solid fa-chevron-right"></i></button>
            
            <div class="carousel-track-wrapper">
                <div class="carousel-track">
                    <!-- Slide 1 -->
                    <div class="carousel-slide reveal-on-scroll">
                        <div class="slide-img-box">
                            <img src="images/work_manhole_covers.jpg" alt="Precast Concrete Manhole Covers">
                        </div>
                        <div class="slide-body">
                            <span class="slide-tag">RCC Production</span>
                            <h3 class="slide-title">Concrete Manhole Covers</h3>
                            <p class="slide-desc">High-load capacity precast concrete cover plates with lifting handles ready for municipal drainage network installation.</p>
                        </div>
                    </div>
                    
                    <!-- Slide 2 -->
                    <div class="carousel-slide reveal-on-scroll reveal-delay-1">
                        <div class="slide-img-box">
                            <img src="images/work_well_installation.jpg" alt="Concrete Well Sinking">
                        </div>
                        <div class="slide-body">
                            <span class="slide-tag">Civil Installation</span>
                            <h3 class="slide-title">RCC Well Sinking</h3>
                            <p class="slide-desc">Sinking and placement of precast concrete well cylinder rings for a groundwater drainage reservoir setup.</p>
                        </div>
                    </div>
                    
                    <!-- Slide 3 -->
                    <div class="carousel-slide reveal-on-scroll reveal-delay-2">
                        <div class="slide-img-box">
                            <img src="images/work_sewage_tanks.jpg" alt="Septic Tank Rings Installation">
                        </div>
                        <div class="slide-body">
                            <span class="slide-tag">Sewage System</span>
                            <h3 class="slide-title">Septic Tank Drainage</h3>
                            <p class="slide-desc">A series of three precast concrete ring systems installed and sealed for residential septic disposal and containment.</p>
                        </div>
                    </div>
                    
                    <!-- Slide 4 -->
                    <div class="carousel-slide reveal-on-scroll">
                        <div class="slide-img-box">
                            <img src="images/work_boundary_fencing.jpg" alt="Compound Boundary Fencing">
                        </div>
                        <div class="slide-body">
                            <span class="slide-tag">Infrastructure</span>
                            <h3 class="slide-title">Boundary Wire Fencing</h3>
                            <p class="slide-desc">Installed precast concrete posts with diagonal strut anchors and barbed wire layout for plot securing.</p>
                        </div>
                    </div>
                    
                    <!-- Slide 5 -->
                    <div class="carousel-slide reveal-on-scroll reveal-delay-1">
                        <div class="slide-img-box">
                            <img src="images/work_concrete_rings.jpg" alt="RCC Well Rings Stacked">
                        </div>
                        <div class="slide-body">
                            <span class="slide-tag">Logistics Dispatch</span>
                            <h3 class="slide-title">Concrete Well Rings</h3>
                            <p class="slide-desc">Large-diameter precast concrete ring segments loaded and secured onto dispatch trucks for site logistics.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="carousel-dots"></div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section-alt" style="border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
    <div class="container" style="text-align: center; max-width: 800px;">
        <span class="section-subtitle subtitle-scrap">Quick Inquiry</span>
        <h2 style="font-size: 2.3rem; margin-bottom: 20px;">Ready to Start Your Project or Recycle Scrap?</h2>
        <p style="color: var(--color-text-secondary); margin-bottom: 35px;">Submit an inquiry through our contact page to instantly chat with our commercial desk via WhatsApp. Get tailored product catalogs or scrap quotations.</p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="contact.php" class="btn btn-primary-gradient"><i class="fa-solid fa-message"></i> Inquire Now</a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', WHATSAPP_PHONE); ?>" target="_blank" class="btn btn-outline"><i class="fa-brands fa-whatsapp text-accent-rcc"></i> Direct Chat</a>
        </div>
    </div>
</section>

<?php
require_once 'footer.php';
?>
