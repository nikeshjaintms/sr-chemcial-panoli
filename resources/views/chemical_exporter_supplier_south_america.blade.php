@extends('layouts.layout')

@section('seo')
    <title>Chemical Supplier &amp; Exporter to South America | S R Chemicals</title>
    <meta name="description" content="Premier Indian manufacturer &amp; bulk exporter of pure grade inorganic phosphate salts to South America. Serving mining, water treatment, &amp; industrial manufacturing in Brazil, Chile, Peru, &amp; Colombia.">
    <meta name="keywords" content="chemical supplier south america, inorganic phosphate exporter, SHMP supplier brazil chile peru colombia argentina, TSP MSP DSP DKP exporter, S R Chemicals, GIDC Panoli">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://srchems.com/chemical-exporter-supplier-south-america">
    <meta property="og:title" content="Chemical Supplier &amp; Exporter to South America | S R Chemicals">
    <meta property="og:description" content="Premier Indian manufacturer &amp; bulk exporter of pure grade inorganic phosphate salts to South America. Serving mining, water treatment, &amp; industrial manufacturing in Brazil, Chile, Peru, &amp; Colombia.">
    <meta property="og:url" content="https://srchems.com/chemical-exporter-supplier-south-america">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/images/blog/south-america-phosphate-export.jpg') }}">

    {{-- JSON-LD Structured Data --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "@id": "https://srchems.com/chemical-exporter-supplier-south-america#webpage",
      "url": "https://srchems.com/chemical-exporter-supplier-south-america",
      "name": "Chemical Supplier & Exporter to South America | S R Chemicals",
      "description": "Premier Indian manufacturer & bulk exporter of pure grade inorganic phosphate salts to South America. Serving Brazil, Chile, Peru, Colombia, and Argentina.",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://srchems.com/"
          },
          {
            "@type": "ListItem",
            "position": 2,
            "name": "Locations",
            "item": "https://srchems.com/#locations"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "South America Export Services",
            "item": "https://srchems.com/chemical-exporter-supplier-south-america"
          }
        ]
      }
    }
    </script>
@endsection

@section('content')
@include('partials.blog_styles')

<style>
/* Additional specific refinements for export location page */
.th-port-badge {
    display: inline-flex;
    align-items: center;
    background: #eef4fc;
    color: #1a4fa0;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 6px;
    margin: 4px 6px 4px 0;
}
.th-port-badge i {
    color: #e8792a;
    margin-right: 6px;
}
.th-hub-card {
    background: #fdfdfd;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 15px;
}
.th-hub-card h5 {
    color: #1a2340;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 6px;
}
.th-hub-card p {
    color: #64748b;
    font-size: 13.5px;
    margin: 0;
    line-height: 1.6;
}

/* High-Contrast Dark Overlay for Page Title & Breadcrumb */
.page-title-dark {
    position: relative;
    background-color: #1a2340;
}
.page-title-dark::before {
    content: "" !important;
    position: absolute !important;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.94) 100%) !important;
    opacity: 1 !important;
    z-index: 1 !important;
}
.page-title-dark .container,
.page-title-dark .breadcrumb-area {
    position: relative;
    z-index: 2;
}
.page-title-dark .pagetitle-heading {
    color: #ffffff !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
    font-weight: 700;
}
.page-title-dark .breadcrumb-area {
    background: rgba(10, 16, 30, 0.85);
    backdrop-filter: blur(8px);
    padding: 14px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
}
.page-title-dark .breadcrumb-item a {
    color: #cbd5e1 !important;
    font-weight: 600;
    font-size: 14px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
    transition: color 0.2s ease;
}
.page-title-dark .breadcrumb-item a:hover {
    color: #e8792a !important;
}
.page-title-dark .breadcrumb-item.active {
    color: #ffffff !important;
    font-weight: 700;
    font-size: 14px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
}
.page-title-dark .breadcrumb-item + .breadcrumb-item::before {
    color: #94a3b8 !important;
}
</style>

{{-- Page Title & Breadcrumb --}}
<section class="page-title-layout2 page-title-light page-title-dark text-center pb-0 bg-overlay bg-parallax">
    <div class="bg-img"><img src="{{ asset('assets/images/blog/south-america-phosphate-export.jpg') }}" alt="Chemical Supplier &amp; Exporter to South America"></div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-10 offset-xl-1">
                <h1 class="pagetitle-heading mt-50">Trusted Inorganic Phosphate Manufacturer &amp; Bulk Exporter to South America</h1>
            </div>
        </div>
    </div>
    <div class="breadcrumb-area">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}"><i class="icon-home"></i> <span>Home</span></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('about') }}"><span>Locations</span></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">South America Export Services</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Main Content Section with Clean B2B Sidebar Layout --}}
<section class="blog-single pt-80 pb-80">
    <div class="container">
        <div class="row">

            {{-- Main Content Column --}}
            <div class="col-lg-8">

                {{-- Hero Banner Image --}}
                <div class="bl-hero-img">
                    <img src="{{ asset('assets/images/blog/south-america-phosphate-export.jpg') }}"
                         alt="Trusted Inorganic Phosphate Manufacturer &amp; Bulk Exporter to South America - S R Chemicals"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/blog/inorganic-chemicals-manufacturer.png') }}'">
                </div>

                {{-- Metadata Tags --}}
                <div class="bl-meta">
                    <span><i class="icon-location"></i> Factory: Panoli, Gujarat (India)</span>
                    <span><i class="fas fa-ship"></i> Direct Maritime Lines: Nhava Sheva &amp; Mundra</span>
                    <span class="bl-badge">Global Export Corridor</span>
                </div>

                {{-- Introduction Section --}}
                <h2 class="bl-h1">Trusted Inorganic Phosphate Manufacturer &amp; Bulk Exporter to South America</h2>

                <p class="bl-p">
                    Welcome to <strong>S R Chemicals</strong>, a premier Indian chemical manufacturer and global exporter specializing in high-purity <strong>Inorganic Phosphate Salts</strong>. Operating from <strong>GIDC Panoli, Gujarat</strong>—the heart of India's chemical manufacturing belt—we supply pure grade and technical pure grade sodium, potassium, and ammonium phosphate compounds to industrial buyers, chemical blenders, and distributors across <strong>South America</strong>.
                </p>

                <p class="bl-p mb-30">
                    Whether your operations are centered in Brazil's industrial corridor (<strong>São Paulo, Santos, Rio de Janeiro</strong>), the mining hubs of <strong>Chile (Santiago, Antofagasta)</strong> and <strong>Peru (Lima, Arequipa)</strong>, or manufacturing zones in <strong>Colombia</strong> and <strong>Argentina</strong>, we deliver factory-direct pricing, consistent assay purity, and reliable deep-sea container logistics.
                </p>

                <div class="mb-40">
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Port of Santos (Brazil)</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> San Antonio &amp; Valparaíso</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Port of Callao (Peru)</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Cartagena &amp; Buenos Aires</span>
                    <span class="th-port-badge"><i class="fas fa-map-marker-alt"></i> South America</span>
                </div>

                <hr class="bl-hr">

                {{-- Strategic Industries Section --}}
                <h2 class="bl-h2">Strategic Industries We Serve in South America</h2>
                <p class="bl-p mb-30">
                    South America’s resource-driven and industrial economies demand high-specification raw materials engineered for heavy-duty performance. Our export portfolio supports core South American industries:
                </p>

                {{-- Industry 1 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">1. Mining, Ore Flotation &amp; Mineral Processing</h3>
                    <p class="bl-box-p">
                        Chile, Peru, and Brazil lead global copper, lithium, and iron ore extraction. Precision mineral separation relies heavily on effective dispersing agents:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Slurry Viscosity &amp; Gangue Dispersion:</strong> High-purity <strong>Sodium Hexametaphosphate (SHMP 68% Pure)</strong> acts as an essential dispersant and depressant in froth flotation circuits, preventing clay and silicate slimes from coating valuable mineral surfaces.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-chip">SHMP 68% Pure</a>
                        <a href="{{ route('tetra_sodium_pyro_phosphate') }}" class="bl-chip">TSPP Pure</a>
                    </div>
                </div>

                {{-- Industry 2 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">2. Industrial Water Treatment &amp; Power Generation</h3>
                    <p class="bl-box-p">
                        Supporting wastewater conditioning and high-pressure boiler maintenance across South American industrial parks:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Scale &amp; Corrosion Inhibition:</strong> Pure grade inorganic polyphosphates (<strong>SHMP, TSPP</strong>) engineered to sequester dissolved calcium and magnesium ions, preventing scale buildup and oxygen pitting in thermal systems.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-chip">SHMP Pure</a>
                        <a href="{{ route('tetra_sodium_pyro_phosphate') }}" class="bl-chip">TSPP Industrial</a>
                    </div>
                </div>

                {{-- Industry 3 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">3. Specialty Formulations, Buffers &amp; Agrochemical Blends</h3>
                    <p class="bl-box-p">
                        Serving South America's vast chemical compounding and specialty nutrient manufacturing sectors:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Precision pH Buffering:</strong> Pure grade <strong>Dipotassium Phosphate (DKP)</strong>, <strong>Monosodium Phosphate (MSP)</strong>, and <strong>Disodium Phosphate (DSP)</strong> for exact pH regulation, high-solubility liquid formulations, and industrial fermentation.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('di_potassium_phosphate') }}" class="bl-chip">DKP Pure</a>
                        <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">MSP Pure</a>
                        <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">DSP Pure</a>
                    </div>
                </div>

                {{-- Industry 4 --}}
                <div class="bl-box mb-40">
                    <h3 class="bl-box-title">4. Metal Surface Treatment &amp; Heavy Manufacturing</h3>
                    <p class="bl-box-p">
                        Supporting automotive assembly, steel fabrication, and industrial equipment manufacturing across Brazil and Argentina:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Alkaline Degreasing &amp; Conversion Coating:</strong> <strong>Trisodium Phosphate (TSP Anhydrous &amp; Crystalline)</strong> for heavy-duty oil and grease removal, paired with <strong>Disodium Phosphate (DSP)</strong> for iron phosphating rust-prevention baths.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-chip">TSP Anhydrous</a>
                        <a href="{{ route('tri_sodium_phosphate_crystals') }}" class="bl-chip">TSP Crystalline</a>
                        <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">DSP Pure</a>
                    </div>
                </div>

                <hr class="bl-hr">

                {{-- Product Portfolio Table --}}
                <h2 class="bl-h2">Export Product Portfolio for the South American Market</h2>
                <p class="bl-p mb-25">
                    High-specification inorganic phosphate compounds available for containerized maritime shipments to South America:
                </p>

                <div class="table-responsive mb-40">
                    <table class="table table-bordered bl-table">
                        <thead>
                            <tr>
                                <th style="min-width:200px;">Product Name</th>
                                <th style="min-width:110px;">Chemical Formula</th>
                                <th style="min-width:180px;">Available Export Grades</th>
                                <th style="min-width:230px;">Primary Application in South America</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-link">Sodium Hexametaphosphate (SHMP)</a>
                                </td>
                                <td><code>(NaPO<sub>3</sub>)<sub>6</sub></code></td>
                                <td>Pure Technical / High P<sub>2</sub>O<sub>5</sub></td>
                                <td>Mining Ore Flotation, Water Treatment, Ceramics</td>
                            </tr>
                            <tr class="alt">
                                <td class="fw-600">
                                    <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-link">Trisodium Phosphate (TSP)</a>
                                </td>
                                <td><code>Na<sub>3</sub>PO<sub>4</sub></code></td>
                                <td>Anhydrous Pure / Crystalline Pure</td>
                                <td>Heavy-Duty Metal Degreasing, Industrial Cleaners</td>
                            </tr>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-link">Monosodium Phosphate (MSP)</a>
                                </td>
                                <td><code>NaH<sub>2</sub>PO<sub>4</sub></code></td>
                                <td>Pure Grade / Technical / Anhydrous</td>
                                <td>Industrial Buffers, Boiler Water Conditioning, Synthesis</td>
                            </tr>
                            <tr class="alt">
                                <td class="fw-600">
                                    <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-link">Disodium Phosphate (DSP)</a>
                                </td>
                                <td><code>Na<sub>2</sub>HPO<sub>4</sub></code></td>
                                <td>Pure Grade / Industrial Pure</td>
                                <td>Metal Phosphating, Chemical Buffering, Emulsifiers</td>
                            </tr>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('di_potassium_phosphate') }}" class="bl-link">Dipotassium Phosphate (DKP)</a>
                                </td>
                                <td><code>K<sub>2</sub>HPO<sub>4</sub></code></td>
                                <td>Pure Grade / Technical Buffer</td>
                                <td>Specialty Formulations, Fermentation, High-Purity Buffers</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="bl-hr">

                {{-- Why South American Importers Partner Section --}}
                <h2 class="bl-h2">Why South American Importers Partner with S R Chemicals</h2>
                <p class="bl-p mb-25">
                    End-to-end manufacturing integrity, moisture-barrier packaging engineered for long-haul ocean transit, and dependable port logistics:
                </p>

                <div class="row mb-40">
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">📦 1. Long-Haul Ocean-Freight Moisture-Proof Packaging</h4>
                            <p class="bl-usp-p mb-10">Transoceanic voyages across varying climate zones require superior barrier protection to prevent hygroscopic caking and powder degradation:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li>Outer heavy-duty 25 kg / 50 kg HDPE woven sacks engineered for high tensile strength.</li>
                                <li>Internal <strong>80–100 micron hermetically sealed LDPE liners</strong> to block ambient humidity.</li>
                                <li>Customized 1000 kg Jumbo / FIBC bag options available for automated bulk unloading.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">🚢 2. Containerized Maritime Logistics to Major South American Ports</h4>
                            <p class="bl-usp-p mb-10">Reliable maritime connectivity from Western India to major South American gateways:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li><strong>Strategic Port Proximity:</strong> Located near Western India’s premier deep-water container terminals (<strong>Nhava Sheva / JNPT and Mundra Port</strong>), ensuring regular sailings to <strong>Port of Santos (Brazil)</strong>, <strong>Port of San Antonio &amp; Valparaíso (Chile)</strong>, <strong>Port of Callao (Peru)</strong>, <strong>Port of Cartagena (Colombia)</strong>, and <strong>Port of Buenos Aires (Argentina)</strong>.</li>
                                <li><strong>Complete Customs Clearance Documentation:</strong> Every shipment includes a batch-specific Certificate of Analysis (COA), GHS-compliant Safety Data Sheet (SDS/MSDS), Certificate of Origin, Bill of Lading, and Detailed Packing List.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">🔬 3. ISO-Benchmarked Quality &amp; Assay Traceability</h4>
                            <p class="bl-usp-p mb-10">Stringent analytical testing at our GIDC Panoli quality control lab:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li>Every exported lot undergoes stringent analytical testing in our Panoli quality control lab.</li>
                                <li>We guarantee verified active assays (P<sub>2</sub>O<sub>5</sub>), ultra-low water insolubles (&lt; 0.05%), and strict trace heavy metal limits (Pb, As, F) to satisfy international compliance benchmarks.</li>
                                <li>Batch-level testing and certified COA accompany every shipment.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <hr class="bl-hr">

                {{-- Request an Export Quote Section --}}
                <div class="bl-cta">
                    <h3 class="bl-cta-title">Request an Export Quote for South America</h3>
                    <p class="bl-cta-p">
                        Strengthen your chemical supply chain with an established Indian phosphate manufacturer. Contact our international export desk today for technical data sheets, free sample evaluations, and competitive CIF / FOB container quotations.
                    </p>
                    <div class="bl-cta-contact">
                        <div>📞 <strong>Export Desk Phone / WhatsApp:</strong> <a href="https://wa.me/919913645555" class="bl-cta-link" target="_blank">+91 9913645555</a></div>
                        <div>📩 <strong>Export Desk Email:</strong> <a href="mailto:info@srchems.com" class="bl-cta-link">info@srchems.com</a></div>
                        <div>🏭 <strong>Plant Address:</strong> Plot No. 1917 &amp; C-1/1918, G.I.D.C., Panoli, Dist.: Bharuch, Panoli - 394116, Gujarat, India</div>
                        <div>⏰ <strong>Operating Hours:</strong> Tuesday – Sunday: 8:00 am – 7:00 pm</div>
                    </div>
                    <a href="{{ route('contact_us') }}" class="bl-cta-btn">Send Export Inquiry <i class="icon-arrow-right"></i></a>
                </div>

                {{-- SEO Tags Footer --}}
                <div class="bl-tags">
                    <strong>Export Tags: </strong>
                    <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-tag">SHMP South America</a>
                    <a href="{{ route('di_potassium_phosphate') }}" class="bl-tag">DKP Exporter</a>
                    <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-tag">TSP Supplier Brazil</a>
                    <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-tag">MSP Pure Grade</a>
                    <a href="{{ route('our_products') }}" class="bl-tag">All Products</a>
                    <a href="{{ route('about') }}" class="bl-tag">About S R Chemicals</a>
                </div>

            </div>{{-- /.col-lg-8 --}}

             {{-- Sidebar Column --}}
            <div class="col-lg-4">

                {{-- Quick Contact Widget --}}
                <div class="bl-sidebar-contact mb-30">
                    <div class="bl-sc-header">South America Export Desk</div>
                    <div class="bl-sc-body">
                        <div class="bl-sc-row">
                            <i class="icon-phone bl-sc-icon"></i>
                            <a href="tel:+919913645555" class="bl-sc-text">+91 9913645555</a>
                        </div>
                        <div class="bl-sc-row">
                            <i class="icon-email bl-sc-icon"></i>
                            <a href="mailto:info@srchems.com" class="bl-sc-text">info@srchems.com</a>
                        </div>
                        <div class="bl-sc-row">
                            <i class="icon-location bl-sc-icon"></i>
                            <span style="font-size:13px; color:#4a5568;">Panoli GIDC, Gujarat, India</span>
                        </div>
                        <a href="{{ route('contact_us') }}" class="bl-sc-btn">Request Quote Now</a>
                    </div>
                </div>

                {{-- Key Thai Ports & Industrial Hubs Card --}}
                <div class="bl-sidebar-card mb-30">
                    <div class="bl-sidebar-card-title">Major South American Hubs Served</div>
                    <div style="padding:15px 18px 5px;">
                        <div class="th-hub-card">
                            <h5><i class="fas fa-ship text-primary mr-1"></i> Port of Laem Chabang</h5>
                            <p>South America's premier deep-sea port serving Chonburi &amp; Rayong industrial zones.</p>
                        </div>
                        <div class="th-hub-card">
                            <h5><i class="fas fa-ship text-primary mr-1"></i> Bangkok Port (Klong Toey)</h5>
                            <p>Direct riverine gateway serving central South America &amp; Greater Bangkok processing plants.</p>
                        </div>
                        <div class="th-hub-card">
                            <h5><i class="fas fa-industry text-primary mr-1"></i> Rayong &amp; Chonburi</h5>
                            <p>Eastern Economic Corridor (EEC) automotive, petrochemical &amp; processing parks.</p>
                        </div>
                    </div>
                </div>

                {{-- Product Range Card --}}
                <div class="bl-sidebar-card mb-30">
                    <div class="bl-sidebar-card-title">Export Phosphate Range</div>
                    <ul class="bl-sidebar-list">
                        <li><a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-sidebar-link">Sodium Hexametaphosphate (SHMP) <i class="icon-arrow-right"></i></a></li>
                        <li><a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-sidebar-link">Trisodium Phosphate (TSP) <i class="icon-arrow-right"></i></a></li>
                        <li><a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-sidebar-link">Monosodium Phosphate (MSP) <i class="icon-arrow-right"></i></a></li>
                        <li><a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-sidebar-link">Disodium Phosphate (DSP) <i class="icon-arrow-right"></i></a></li>
                        <li><a href="{{ route('di_potassium_phosphate') }}" class="bl-sidebar-link">Dipotassium Phosphate (DKP) <i class="icon-arrow-right"></i></a></li>
                        <li><a href="{{ route('our_products') }}" class="bl-sidebar-link bl-sidebar-link-primary">View All Products <i class="icon-arrow-right"></i></a></li>
                    </ul>
                </div>

                {{-- About S R Chemicals Card --}}
                <div class="bl-sidebar-card">
                    <div class="bl-sidebar-card-title">About S R Chemicals</div>
                    <p class="bl-sidebar-about-p">
                        Premier Indian manufacturer &amp; bulk exporter of high-purity inorganic phosphate salts. Operating from GIDC Panoli, Gujarat, delivering factory-direct chemical quality to South America.
                    </p>
                    <a href="{{ route('about') }}" class="bl-sidebar-about-link">Learn More About Us <i class="icon-arrow-right"></i></a>
                </div>

            </div>{{-- /.col-lg-4 --}}

        </div>
    </div>
</section>

{{-- Related Products Section --}}
<section class="bl-related-section">
    <div class="container">
        <div class="text-center mb-40">
            <h2 class="bl-related-title">Explore Phosphate Compounds for Export</h2>
            <p class="bl-related-sub">Browse SR Chems inorganic salts available for bulk international orders.</p>
        </div>
        <div class="row text-center">
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">🧪</span>SHMP
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">⚗️</span>TSP
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">🔬</span>MSP
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">🧪</span>DSP
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('di_potassium_phosphate') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">🌿</span>DKP
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-20">
                <a href="{{ route('our_products') }}" class="bl-product-tile">
                    <span class="bl-pt-icon">📦</span>All Products
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
