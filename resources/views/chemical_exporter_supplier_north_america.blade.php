@extends('layouts.layout')

@section('seo')
    <title>Chemical Supplier &amp; Exporter to North America | S R Chemicals</title>
    <meta name="description" content="Leading Indian manufacturer &amp; bulk exporter of pure grade inorganic phosphate salts to North America. Serving oil &amp; gas, water treatment, &amp; manufacturing across the USA, Canada, and Mexico.">
    <meta name="keywords" content="chemical supplier north america, inorganic phosphate exporter, SHMP supplier USA canada mexico, TSP MSP DSP DKP exporter, S R Chemicals, GIDC Panoli">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://srchems.com/chemical-exporter-supplier-north-america">
    <meta property="og:title" content="Chemical Supplier &amp; Exporter to North America | S R Chemicals">
    <meta property="og:description" content="Leading Indian manufacturer &amp; bulk exporter of pure grade inorganic phosphate salts to North America. Serving oil &amp; gas, water treatment, &amp; manufacturing across the USA, Canada, and Mexico.">
    <meta property="og:url" content="https://srchems.com/chemical-exporter-supplier-north-america">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/images/blog/north-america-phosphate-export.jpg') }}">

    {{-- JSON-LD Structured Data --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "@id": "https://srchems.com/chemical-exporter-supplier-north-america#webpage",
      "url": "https://srchems.com/chemical-exporter-supplier-north-america",
      "name": "Chemical Supplier & Exporter to North America | S R Chemicals",
      "description": "Leading Indian manufacturer & bulk exporter of pure grade inorganic phosphate salts to North America. Serving USA, Canada, and Mexico industrial zones.",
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
            "name": "North America Export Services",
            "item": "https://srchems.com/chemical-exporter-supplier-north-america"
          }
        ]
      }
    }
    </script>
@endsection

@section('content')
@include('partials.blog_styles')

<style>
/* Additional specific refinements for North America export page */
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
    <div class="bg-img"><img src="{{ asset('assets/images/blog/north-america-phosphate-export.jpg') }}" alt="Chemical Supplier &amp; Exporter to North America"></div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-10 offset-xl-1">
                <h1 class="pagetitle-heading mt-50">Trusted Inorganic Phosphate Manufacturer &amp; Bulk Exporter to North America</h1>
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
                    <li class="breadcrumb-item active" aria-current="page">North America Export Services</li>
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
                    <img src="{{ asset('assets/images/blog/north-america-phosphate-export.jpg') }}" alt="Inorganic Phosphate Salt Export from India to North America">
                </div>

                {{-- Metadata Tags --}}
                <div class="bl-meta">
                    <span><i class="icon-location"></i> Factory: Panoli, Gujarat (India)</span>
                    <span><i class="fas fa-ship"></i> Direct Maritime Lines: Nhava Sheva &amp; Mundra</span>
                    <span class="bl-badge">Global Export Corridor</span>
                </div>

                {{-- Introduction Section --}}
                <h2 class="bl-h1">Trusted Inorganic Phosphate Manufacturer &amp; Bulk Exporter to North America</h2>

                <p class="bl-p">
                    Welcome to <strong>S R Chemicals</strong>, a premier Indian chemical manufacturer and global exporter specializing in high-purity <strong>Inorganic Phosphate Salts</strong>. Operating from <strong>GIDC Panoli, Gujarat</strong>—the heart of India's chemical manufacturing belt—we supply pure grade and technical pure grade sodium, potassium, and ammonium phosphate compounds to industrial buyers, chemical blenders, and bulk distributors across the <strong>United States, Canada, and Mexico</strong>.
                </p>

                <p class="bl-p mb-30">
                    Whether your operations are centered along the <strong>U.S. Gulf Coast (Houston, Louisiana)</strong>, the industrial manufacturing belt of the <strong>Midwest and Ontario</strong>, or key cross-border manufacturing hubs in <strong>Monterrey and Central Mexico</strong>, we deliver factory-direct pricing, consistent analytical purity, and dependable containerized ocean logistics.
                </p>

                <div class="mb-40">
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Port of Houston</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> LA / Long Beach &amp; Savannah</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Port of Vancouver</span>
                    <span class="th-port-badge"><i class="fas fa-ship"></i> Manzanillo &amp; Veracruz</span>
                    <span class="th-port-badge"><i class="fas fa-map-marker-alt"></i> U.S., Canada &amp; Mexico</span>
                </div>

                <hr class="bl-hr">

                {{-- Strategic Industries Section --}}
                <h2 class="bl-h2">Strategic Industries We Serve in North America</h2>
                <p class="bl-p mb-30">
                    North America’s advanced industrial and energy sectors demand strict batch-to-batch consistency and verified chemical specifications. Our export portfolio supports core North American industries:
                </p>

                {{-- Industry 1 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">1. Oil &amp; Gas Drilling Fluids &amp; Petrochemicals</h3>
                    <p class="bl-box-p">
                        Serving energy exploration and oilfield service companies across Texas, Oklahoma, and Alberta:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Drilling Mud Thinners &amp; Dispersants:</strong> High-purity <strong>Sodium Hexametaphosphate (SHMP 68% Pure)</strong>, <strong>Sodium Acid Pyrophosphate (SAPP)</strong>, and <strong>Tetrasodium Pyrophosphate (TSPP)</strong> reduce slurry viscosity, control gel strength, and disperse clay solids in water-based drilling fluids.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-chip">SHMP 68% Pure</a>
                        <a href="{{ route('sodium_acid_pyrophosphate') }}" class="bl-chip">SAPP Pure</a>
                        <a href="{{ route('tetra_sodium_pyro_phosphate') }}" class="bl-chip">TSPP Industrial</a>
                    </div>
                </div>

                {{-- Industry 2 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">2. Industrial Water Treatment &amp; Power Generation</h3>
                    <p class="bl-box-p">
                        Supporting commercial HVAC, municipal facilities, and high-pressure boiler systems across North America:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Scale &amp; Corrosion Inhibition:</strong> Pure grade inorganic polyphosphates (<strong>SHMP, MSP, DSP</strong>) engineered to sequester calcium and magnesium hardness ions, preventing mineral scale buildup and pipe corrosion in thermal systems.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-chip">SHMP Pure</a>
                        <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">MSP Anhydrous</a>
                        <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">DSP Pure</a>
                    </div>
                </div>

                {{-- Industry 3 --}}
                <div class="bl-box mb-30">
                    <h3 class="bl-box-title">3. Metal Finishing, Automotive &amp; Heavy Manufacturing</h3>
                    <p class="bl-box-p">
                        Supporting automotive assembly, steel fabrication, and aerospace surface treatment plants across the U.S. Midwest, Canada, and Mexico:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Alkaline Degreasing &amp; Conversion Coating:</strong> <strong>Trisodium Phosphate (TSP Anhydrous &amp; Crystalline)</strong> for heavy-duty industrial oil and grease removal, paired with <strong>Disodium Phosphate (DSP)</strong> for buffered iron phosphating rust-prevention baths.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-chip">TSP Anhydrous</a>
                        <a href="{{ route('tri_sodium_phosphate_crystals') }}" class="bl-chip">TSP Crystalline</a>
                        <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-chip">DSP Pure</a>
                    </div>
                </div>

                {{-- Industry 4 --}}
                <div class="bl-box mb-40">
                    <h3 class="bl-box-title">4. Specialty Formulations, Ceramics &amp; Industrial Cleaners</h3>
                    <p class="bl-box-p">
                        Serving chemical compounders, ceramic tile manufacturers, and industrial detergent blenders:
                    </p>
                    <ul class="bl-ul mb-20">
                        <li><strong>Deflocculation &amp; Precision pH Buffering:</strong> Pure grade <strong>Dipotassium Phosphate (DKP)</strong> and <strong>SHMP</strong> for accurate pH regulation, slip viscosity reduction in ceramics, and high-efficiency industrial cleaning formulations.</li>
                    </ul>
                    <div class="bl-chips">
                        <span class="bl-chip-label">Featured:</span>
                        <a href="{{ route('di_potassium_phosphate') }}" class="bl-chip">DKP Pure</a>
                        <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-chip">SHMP Pure</a>
                    </div>
                </div>

                <hr class="bl-hr">

                {{-- Product Portfolio Table --}}
                <h2 class="bl-h2">Export Product Portfolio for the North American Market</h2>
                <p class="bl-p mb-25">
                    High-specification inorganic phosphate compounds available for containerized maritime shipments to North America:
                </p>

                <div class="table-responsive mb-40">
                    <table class="table table-bordered bl-table">
                        <thead>
                            <tr>
                                <th style="min-width:200px;">Product Name</th>
                                <th style="min-width:110px;">Chemical Formula</th>
                                <th style="min-width:180px;">Available Export Grades</th>
                                <th style="min-width:230px;">Primary Application in North America</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-link">Sodium Hexametaphosphate (SHMP)</a>
                                </td>
                                <td><code>(NaPO<sub>3</sub>)<sub>6</sub></code></td>
                                <td>Pure Technical / High P<sub>2</sub>O<sub>5</sub></td>
                                <td>Oilfield Drilling Fluids, Water Treatment, Ceramics</td>
                            </tr>
                            <tr class="alt">
                                <td class="fw-600">
                                    <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-link">Trisodium Phosphate (TSP)</a>
                                </td>
                                <td><code>Na<sub>3</sub>PO<sub>4</sub></code></td>
                                <td>Anhydrous Pure / Crystalline Pure</td>
                                <td>Metal Surface Treatment, Heavy-Duty Degreasing</td>
                            </tr>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-link">Monosodium Phosphate (MSP)</a>
                                </td>
                                <td><code>NaH<sub>2</sub>PO<sub>4</sub></code></td>
                                <td>Pure Grade / Technical / Anhydrous</td>
                                <td>Boiler Water Conditioning, Industrial pH Buffers</td>
                            </tr>
                            <tr class="alt">
                                <td class="fw-600">
                                    <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="bl-link">Disodium Phosphate (DSP)</a>
                                </td>
                                <td><code>Na<sub>2</sub>HPO<sub>4</sub></code></td>
                                <td>Pure Grade / Industrial Pure</td>
                                <td>Iron Phosphating Baths, Chemical Synthesis, Buffers</td>
                            </tr>
                            <tr>
                                <td class="fw-600">
                                    <a href="{{ route('di_potassium_phosphate') }}" class="bl-link">Dipotassium Phosphate (DKP)</a>
                                </td>
                                <td><code>K<sub>2</sub>HPO<sub>4</sub></code></td>
                                <td>Pure Grade / Technical Buffer</td>
                                <td>Specialty Formulations, Fermentation, Liquid Buffers</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="bl-hr">

                {{-- Why North American Importers Partner Section --}}
                <h2 class="bl-h2">Why North American Importers Partner with S R Chemicals</h2>
                <p class="bl-p mb-25">
                    End-to-end manufacturing integrity, moisture-barrier packaging engineered for long-haul maritime transit, and dependable port logistics:
                </p>

                <div class="row mb-40">
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">📦 1. Transoceanic Moisture-Proof Packaging</h4>
                            <p class="bl-usp-p mb-10">Long-haul maritime transit across varying temperature and humidity zones requires heavy-duty barrier protection to prevent hygroscopic caking and powder degradation:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li>Outer heavy-duty 25 kg / 50 kg (or custom 50 lb) high-tensile HDPE woven bags.</li>
                                <li>Internal <strong>80–100 micron hermetically sealed LDPE liners</strong> to block ambient moisture.</li>
                                <li>Customized 1000 kg (2200 lb) Jumbo / FIBC super sacks available for automated silo and hopper unloading.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">🚢 2. Containerized Shipping Logistics to Major North American Ports</h4>
                            <p class="bl-usp-p mb-10">Reliable maritime connectivity from Western India to major North American gateways:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li><strong>Strategic Port Proximity:</strong> Located near Western India’s premier deep-water container terminals (<strong>Nhava Sheva / JNPT and Mundra Port</strong>), ensuring frequent sailings to <strong>Port of Houston</strong>, <strong>Port of Savannah</strong>, <strong>Port of New York/New Jersey</strong>, <strong>Ports of Los Angeles &amp; Long Beach</strong>, <strong>Port of Vancouver</strong>, and <strong>Ports of Manzanillo &amp; Veracruz</strong>.</li>
                                <li><strong>Complete Customs &amp; Regulatory Documentation:</strong> Every shipment includes a batch-specific Certificate of Analysis (COA), GHS-compliant Safety Data Sheet (SDS), Certificate of Origin, Bill of Lading, and Detailed Packing List for smooth customs clearance.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-12 mb-20">
                        <div class="bl-usp-card">
                            <h4 class="bl-usp-title">🔬 3. ISO-Benchmarked Quality &amp; Assay Traceability</h4>
                            <p class="bl-usp-p mb-10">Comprehensive analytical testing at our GIDC Panoli quality control laboratory:</p>
                            <ul class="bl-ul mb-0" style="font-size:13.5px;">
                                <li>Verified active assays (P<sub>2</sub>O<sub>5</sub>) and accurate 1% solution pH on every exported lot.</li>
                                <li>Ultra-low water insolubles (&lt; 0.05%) and strict trace heavy metal limits (Pb, As, F).</li>
                                <li>Batch-level testing and certified COA accompany every shipment.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <hr class="bl-hr">

                {{-- Request an Export Quote Section --}}
                <div class="bl-cta">
                    <h3 class="bl-cta-title">Request an Export Quote for North America</h3>
                    <p class="bl-cta-p">
                        Strengthen your chemical supply chain with an established Indian phosphate manufacturer. Contact our international export desk today for technical specification sheets, free sample evaluations, and competitive CIF / FOB container quotations.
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
                    <a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-tag">SHMP North America</a>
                    <a href="{{ route('di_potassium_phosphate') }}" class="bl-tag">DKP Exporter</a>
                    <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="bl-tag">TSP Supplier USA</a>
                    <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="bl-tag">MSP Pure Grade</a>
                    <a href="{{ route('our_products') }}" class="bl-tag">All Products</a>
                    <a href="{{ route('about') }}" class="bl-tag">About S R Chemicals</a>
                </div>

            </div>{{-- /.col-lg-8 --}}

            {{-- Sidebar Column --}}
            <div class="col-lg-4">

                {{-- Quick Contact Widget --}}
                <div class="bl-sidebar-contact mb-30">
                    <div class="bl-sc-header">North America Export Desk</div>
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

                {{-- Key North Ports & Industrial Hubs Card --}}
                <div class="bl-sidebar-card mb-30">
                    <div class="bl-sidebar-card-title">Major North American Hubs Served</div>
                    <div style="padding:15px 18px 5px;">
                        <div class="th-hub-card">
                            <h5><i class="fas fa-ship text-primary mr-1"></i> Port of Laem Chabang</h5>
                            <p>North America's premier deep-sea port serving Chonburi &amp; Rayong industrial zones.</p>
                        </div>
                        <div class="th-hub-card">
                            <h5><i class="fas fa-ship text-primary mr-1"></i> Bangkok Port (Klong Toey)</h5>
                            <p>Direct riverine gateway serving central North America &amp; Greater Bangkok processing plants.</p>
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
                        Premier Indian manufacturer &amp; bulk exporter of high-purity inorganic phosphate salts. Operating from GIDC Panoli, Gujarat, delivering factory-direct chemical quality to North America.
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
