<?php include 'header.php';?>
<title>Flame Proof Chillers Watercooled | 6–120 TR | Frizcool</title>
<meta name="description" content="Flame Proof Chillers Watercooled by Frizcool, 6 TR to 120 TR, for oil &amp; gas, chemical, pharma and battery plants in hazardous areas. Get a quote today">
<link rel="canonical" href="https://frizcoolindia.com/flame-proof-chillers-watercooled">

<style>
/* ---- Hero ---- */
.fp-hero-title {
    font-size: 36px;
    font-weight: 800;
    color: #0a2540;
    line-height: 1.2;
    margin-bottom: 16px;
}
.fp-hero-desc {
    color: #555;
    font-size: 15px;
    line-height: 1.75;
    margin-bottom: 24px;
}

/* Capacity */
.capacity-selector { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.capacity-btn {
    padding: 8px 20px;
    border: 1.5px solid #ccc;
    border-radius: 4px;
    font-weight: 600;
    font-size: 15px;
    color: #0a2540;
    text-decoration: none;
    transition: all 0.2s;
    background: #fff;
    cursor: pointer;
}
.capacity-btn:hover, .capacity-btn.active {
    background: #f38446;
    border-color: #f38446;
    color: #fff;
    text-decoration: none;
}
.capacity-range-sep {
    color: #888;
    font-weight: 600;
    font-size: 14px;
}
.fp-cta-row { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
.fp-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    background: #f38446;
    color: #fff;
    font-weight: 700;
    font-size: 15px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.2s;
}
.fp-btn-primary:hover { background: #d9693a; color: #fff; text-decoration: none; }

/* ---- Section heading with orange bar ---- */
.fp-section-title {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}
.fp-section-title::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 34px;
    background: #f38446;
    border-radius: 3px;
    flex-shrink: 0;
}
.fp-section-title h2,
.fp-section-title h3 {
    font-size: 26px !important;
    font-weight: 700;
    color: #0a2540;
    margin: 0;
    line-height: 1.3;
}
.fp-sub-heading {
    font-size: 20px;
    font-weight: 700;
    color: #0a2540;
    margin: 28px 0 14px;
}

/* ---- Inline accent link ---- */
.fp-link {
    color: #f38446;
    font-weight: 600;
    text-decoration: none;
}
.fp-link:hover {
    color: #d9693a;
    text-decoration: underline;
}

/* ---- Spec & comparison tables ---- */
.fp-table-wrap { overflow-x: auto; }
.fp-spec-table { width: 100%; border-collapse: collapse; font-size: 15px; }
.fp-spec-table thead tr { background: #f38446; color: #fff; }
.fp-spec-table th { padding: 12px 16px; font-weight: 600; text-align: left; }
.fp-spec-table td { padding: 11px 16px; border-bottom: 1px solid #eee; color: #444; }
.fp-spec-table tr:nth-child(even) td { background: #fdf8f5; }
.fp-spec-table td:first-child { font-weight: 600; color: #0a2540; }

/* ---- CTA box inside specs ---- */
.fp-cta-box {
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    padding: 32px 24px;
    background: #fff;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    box-sizing: border-box;
    white-space: normal;
    overflow: hidden;
}
.fp-cta-box-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    background: #fdf1ea;
    color: #f38446;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 16px;
}
.fp-cta-box p {
    font-size: 15px;
    color: #555;
    margin-bottom: 20px;
    line-height: 1.65;
    width: 100%;
    white-space: normal;
    overflow-wrap: break-word;
    word-wrap: break-word;
}
.fp-cta-box a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 22px;
    border: 1.5px solid #f38446;
    border-radius: 6px;
    color: #f38446;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s;
}
.fp-cta-box a:hover { background: #f38446; color: #fff; text-decoration: none; }

/* ---- Feature cards ---- */
.fp-feat-card {
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    height: 100%;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.fp-feat-card:hover {
    border-color: #f38446;
    box-shadow: 0 6px 20px rgba(10, 37, 64, 0.06);
}
.fp-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    background: #fdf1ea;
    color: #f38446;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.fp-feat-card p {
    color: #0a2540;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.5;
    margin: 0;
}

/* ---- Application cards ---- */
.fp-app-card {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-top: 3px solid #f38446;
    border-radius: 10px;
    padding: 22px 20px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    height: 100%;
    transition: transform 0.2s, box-shadow 0.2s;
}
.fp-app-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(10, 37, 64, 0.07);
}
.fp-app-card h3 {
    font-size: 16px;
    font-weight: 700;
    color: #0a2540;
    margin: 0 0 6px;
}
.fp-app-card p {
    font-size: 14px;
    color: #555;
    margin: 0;
    line-height: 1.55;
}

/* ---- How to choose steps ---- */
.fp-step-item {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 18px 20px;
    height: 100%;
}
.fp-step-num {
    min-width: 34px;
    height: 34px;
    background: #f38446;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 15px;
    flex-shrink: 0;
}
.fp-step-item p {
    margin: 4px 0 0;
    color: #444;
    font-size: 15px;
    line-height: 1.6;
}

/* ---- Other cooling callout ---- */
.fp-callout {
    background: #fafafa;
    border: 1px solid #eee;
    border-left: 4px solid #f38446;
    border-radius: 8px;
    padding: 24px 28px;
}
.fp-callout p {
    margin: 0;
    color: #444;
    font-size: 15px;
    line-height: 1.8;
}

/* ---- Why Choose (dark) ---- */
.fp-why-section { background: #0a2540; padding: 50px 0; }
.fp-why-title { color: #fff !important; font-size: 28px !important; font-weight: 800; line-height: 1.3; margin-bottom: 0; }
.fp-why-divider { width: 44px; height: 3px; background: #f38446; margin-top: 16px; }
.fp-why-text { color: rgba(255,255,255,0.85); font-size: 16px; line-height: 1.85; margin: 0; }
.fp-why-text a { color: #f38446; font-weight: 600; text-decoration: none; }
.fp-why-text a:hover { text-decoration: underline; }

/* ---- FAQ accordion ---- */
.faq-col-item { border-bottom: 1px solid #e8e8e8; }
.faq-col-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    cursor: pointer;
}
.faq-col-question h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #0a2540;
    padding-right: 12px;
    line-height: 1.4;
}
.faq-col-question .faq-tog {
    color: #f38446;
    font-size: 22px;
    font-weight: 400;
    line-height: 1;
    flex-shrink: 0;
    width: 24px;
    text-align: center;
}
.faq-col-body { padding: 0 24px 16px 0; color: #555; font-size: 15px; display: none; line-height: 1.7; }

@media (max-width: 991px) {
    .fp-why-title { font-size: 24px !important; }
}
@media (max-width: 576px) {
    .fp-hero-title { font-size: 26px; }
    .fp-section-title h2,
    .fp-section-title h3 { font-size: 22px !important; }
    .fp-cta-row { flex-direction: column; }
    .fp-btn-primary { text-align: center; justify-content: center; }
    .fp-callout { padding: 20px; }
}
</style>

<?php include 'navbar.php';?>
<!-- content begin -->

<!-- ===================== HERO ===================== -->
<section id="subheader">
    <div class="container relative z-index-1000 mv-pt-100 pb-4">
        <ul class="crumb pb-50">
            <li><a href="index.php">Home</a></li>
            <li><a href="flame-proof-chillers.php">Flame Proof Chillers</a></li>
            <li class="active">Flame Proof Chillers Watercooled</li>
        </ul>

        <div class="row g-4 gx-5 align-items-center pt-5">
            <!-- Product image carousel -->
            <div class="col-lg-6">
                <div class="bg-color-3 relative overflow-hidden rounded-20px mb-4 p-3 pb-4">
                    <div class="text-center">
                        <img id="mainProductImage" src="img/products/flame-proof-chillers-pd/watercooled/w1.png" class="w-80" alt="Flame Proof Chillers Watercooled">
                    </div>

                    <div class="col-lg-12">
                        <div class="owl-custom-nav menu-float px-5" data-target="#img-carousel">
                            <a class="btn-next"></a>
                            <a class="btn-prev"></a>

                            <div id="img-carousel" class="owl-carousel owl-theme owl-4-margin-15">
                                <div class="item">
                                    <a href="img/products/flame-proof-chillers-pd/watercooled/w1.png" class="image-popup d-block hover">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2">
                                                <h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4>
                                            </div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-chillers-pd/watercooled/w1.png" class="img-fluid hover-scale-1-2" alt="Flame Proof Chillers Watercooled view 1">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-chillers-pd/watercooled/w2.png" class="image-popup d-block hover">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2">
                                                <h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4>
                                            </div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-chillers-pd/watercooled/w2.png" class="img-fluid hover-scale-1-2" alt="Flame Proof Chillers Watercooled view 2">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-chillers-pd/watercooled/w3.png" class="image-popup d-block hover">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2">
                                                <h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4>
                                            </div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-chillers-pd/watercooled/w3.png" class="img-fluid hover-scale-1-2" alt="Flame Proof Chillers Watercooled view 3">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-chillers-pd/watercooled/w4.png" class="image-popup d-block hover">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2">
                                                <h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4>
                                            </div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-chillers-pd/watercooled/w4.png" class="img-fluid hover-scale-1-2" alt="Flame Proof Chillers Watercooled view 4">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product info -->
            <div class="col-lg-6">
                <h1 class="fp-hero-title">Flame-Proof Chillers Water-Cooled for Hazardous Areas</h1>
                <p class="fp-hero-desc">Flame Proof Chillers Watercooled units cool process water safely in plants where flammable gas, vapour or dust can be in the air. I-Friz Cool (India) Pvt. Ltd. has designed and built flameproof cooling equipment in Navi Mumbai since 1996. Our Flame Proof Chillers Watercooled range runs from 6 TR to 120 TR and is built for refineries, chemical plants, pharma units and battery lines, where a standard chiller simply isn’t allowed.</p>

                <div class="capacity-selector">
                    <a href="#" class="capacity-btn active">6 TR</a>
                    <span class="capacity-range-sep">to</span>
                    <a href="#" class="capacity-btn">120 TR</a>
                </div>

                <div class="fp-cta-row">
                    <a href="request-a-quote.php" class="fp-btn-primary">Request a Quote &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== OVERVIEW & COMPARISON ===================== -->
<section id="overview" style="padding:45px 0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="fp-section-title"><h2>What Are Flame Proof Chillers Watercooled?</h2></div>
                <p style="color:#555; font-size:15px; line-height:1.8; margin-bottom:0;">A water-cooled chiller removes heat from your process and passes it to condenser water, which then goes to a cooling tower. In Flame Proof Chillers Watercooled, every part that could spark, such as the compressor motor, pumps, starters and control panel, sits inside a flameproof enclosure. If gas ever ignites inside, the enclosure holds the flame in. This Ex “d” protection is defined in IEC 60079-1, and in India hazardous area equipment is approved by PESO.</p>

                <h3 class="fp-sub-heading">Flame Proof Chillers: Water-Cooled vs. Air-Cooled</h3>
                <div class="fp-table-wrap">
                    <table class="fp-spec-table">
                        <thead>
                            <tr>
                                <th style="width:32%;"></th>
                                <th style="width:34%;">Watercooled</th>
                                <th style="width:34%;">Air-cooled</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Heat rejection</td>
                                <td>Cooling tower water</td>
                                <td>Condenser fans</td>
                            </tr>
                            <tr>
                                <td>Efficiency in hot weather</td>
                                <td>Stays high</td>
                                <td>Drops as ambient rises</td>
                            </tr>
                            <tr>
                                <td>Footprint and noise</td>
                                <td>Compact, quieter</td>
                                <td>Larger, louder</td>
                            </tr>
                            <tr>
                                <td>Needs</td>
                                <td>Cooling tower and water supply</td>
                                <td>Open space with airflow</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="mt-3 mb-0" style="color:#555; font-size:15px; line-height:1.7;">If your site has no cooling tower, our <a href="flame-proof-chillers-aircooled.php" class="fp-link">Flame Proof Chillers Aircooled</a> may suit you better. You can compare both on the <a href="flame-proof-chillers.php" class="fp-link">Flame Proof Chillers</a> page.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== KEY FEATURES ===================== -->
<section id="key-features" style="background:#fafafa; padding:50px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>Key Features of Our Flame Proof Chillers Watercooled</h2></div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-shield-check"></i></div>
                    <p>Explosion-proof build for classified hazardous areas</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-droplet-half"></i></div>
                    <p>Corrosion-resistant construction for chemical fumes and coastal air</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-lightning-charge"></i></div>
                    <p>Energy-efficient design with steady water flow through the condenser</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-thermometer-half"></i></div>
                    <p>Custom temperature control to match your process</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-sun"></i></div>
                    <p>Works in high ambient heat without losing capacity</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-fire"></i></div>
                    <p>Overload protection and fire suppression readiness</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-feat-card">
                    <div class="fp-icon-badge"><i class="bi bi-wrench-adjustable"></i></div>
                    <p>Easy to service, with parts you can reach quickly</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SPECIFICATIONS ===================== -->
<section id="specifications" style="padding:50px 0;">
    <div class="container">
        <div class="fp-section-title"><h3>Flame Proof Chillers Watercooled Specifications</h3></div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-8">
                <div class="fp-table-wrap">
                    <table class="fp-spec-table">
                        <thead>
                            <tr>
                                <th style="width:40%;">Parameter</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Capacity</td><td>6 TR to 120 TR</td></tr>
                            <tr><td>Condenser</td><td>Water-cooled, linked to a cooling tower</td></tr>
                            <tr><td>Temperature control</td><td>Set to your process needs</td></tr>
                            <tr><td>Protection</td><td>Flameproof enclosures, overload protection</td></tr>
                            <tr><td>Quality</td><td>ISO 9001 certified manufacturing</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="fp-cta-box w-100">
                    <div class="fp-cta-box-icon"><i class="bi bi-sliders"></i></div>
                    <p>Need a different capacity or voltage? Request a quote and our team will size the chiller for you.</p>
                    <a href="request-a-quote.php">Request a Quote &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== APPLICATIONS ===================== -->
<section id="applications" style="background:#fafafa; padding:50px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>Where Flame Proof Chillers Water cooled Are Used</h2></div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-fuel-pump"></i></div>
                    <div>
                        <h3>Oil and gas:</h3>
                        <p>refinery process cooling, gas processing and terminals</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <h3>Chemical and petrochemical plants:</h3>
                        <p>reactor jackets and solvent condensers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-capsule"></i></div>
                    <div>
                        <h3>Pharmaceuticals:</h3>
                        <p>API reactors and solvent recovery</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-battery-charging"></i></div>
                    <div>
                        <h3>Battery and electronics manufacturing:</h3>
                        <p>cooling around flammable electrolytes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-eyedropper"></i></div>
                    <div>
                        <h3>Laboratories and research facilities:</h3>
                        <p>test rigs handling volatile chemicals</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fp-app-card">
                    <div class="fp-icon-badge"><i class="bi bi-cup-straw"></i></div>
                    <div>
                        <h3>Food and beverage:</h3>
                        <p>alcohol and extraction processes</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== HOW TO CHOOSE ===================== -->
<section id="how-to-choose" style="padding:50px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>How to Choose Flame Proof Chillers Watercooled</h2></div>
        <p style="color:#555; font-size:15px; margin-bottom:24px;">Keep these details ready before you ask for a quote:</p>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="fp-step-item">
                    <div class="fp-step-num">1</div>
                    <p>Hazardous zone, gas group and temperature class of the location</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="fp-step-item">
                    <div class="fp-step-num">2</div>
                    <p>Process heat load, chilled water flow and outlet temperature</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="fp-step-item">
                    <div class="fp-step-num">3</div>
                    <p>Cooling tower water temperature and water quality</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="fp-step-item">
                    <div class="fp-step-num">4</div>
                    <p>Available power supply</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== OTHER COOLING ===================== -->
<section id="other-cooling" style="padding:0 0 50px;">
    <div class="container">
        <div class="fp-section-title"><h2>Other Frizcool Cooling for Hazardous</h2></div>
        <div class="fp-callout">
            <p>A chiller handles process water. For rooms and buildings in the same plant, look at our <a href="flame-proof-split-ac.php" class="fp-link">Flame Proof Split AC</a> for small rooms, <a href="flame-proof-ducted-ac.php" class="fp-link">Flame Proof Ducted AC</a> for larger control buildings and <a href="flame-proof-shelter-hvac.php" class="fp-link">Flame Proof Shelter HVAC</a> for site shelters. For chemical storage there’s the <a href="flame-proof-cold-room.php" class="fp-link">Flame Proof Cold Room</a>, and for safe areas our <a href="industrial-chillers.php" class="fp-link">Industrial Chillers</a>. Browse all <a href="chillers.php" class="fp-link">Chillers</a>.</p>
        </div>
    </div>
</section>

<!-- ===================== WHY CHOOSE FRIZCOOL ===================== -->
<section id="why-frizcool" class="fp-why-section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <h2 class="fp-why-title">Why Choose Frizcool for Flame Proof Chillers Watercooled?</h2>
                <div class="fp-why-divider"></div>
            </div>
            <div class="col-lg-7">
                <p class="fp-why-text">We have nearly three decades of flameproof experience, and we design and build every unit in our own Navi Mumbai factory. Each Flame Proof Chillers Watercooled system is sized to your load, not picked off a shelf. Spares are available through our <a href="tools-spares.php">Tools &amp; Spares</a> range. Read more <a href="about-us.php">about us</a>, <a href="contact-us.php">contact us</a> or call <a href="tel:+918928709055">+91 89287 09055</a>.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FAQs ===================== -->
<section id="faqs" style="padding:50px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>Flame Proof Chillers Water-Cooled FAQs</h2></div>
        <div class="col-12 mt-1">
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h3>What capacities does Frizcool offer?</h3>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">Frizcool’s Flame Proof Chillers Watercooled range covers 6 TR to 120 TR. Other sizes can be discussed.</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h3>Is a watercooled chiller better than an air-cooled one?</h3>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">It is usually more efficient and compact, especially in hot weather. It does need a cooling tower. Without one, choose an air-cooled flameproof chiller.</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h3>Which industries use Flame Proof Chillers Watercooled?</h3>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">Oil and gas, chemical and petrochemical plants, pharma, battery manufacturing, laboratories and food and beverage processing.</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h3>Can a normal chiller be used in a hazardous area?</h3>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">No. Its motors, starters and switches can spark and ignite gas. You need Flame Proof Chillers Watercooled or air-cooled units.</div>
            </div>
        </div>
    </div>
</section>
<!-- content close -->

<?php include 'footer.php';?>

<script>
$(window).on('load', function () {

    /* ---- Carousel ---- */
    setTimeout(function () {
        var carousel = $('#img-carousel');
        carousel.on('changed.owl.carousel', function (event) {
            var $active = $(event.target).find('.owl-item.active').not('.cloned').first();
            var imgSrc = $active.find('img').attr('src');
            if (imgSrc) {
                $('#mainProductImage').fadeOut(200, function () { $(this).attr('src', imgSrc).fadeIn(200); });
            }
        });
        carousel.find('.item').on('click', function () {
            var imgSrc = $(this).find('img').attr('src');
            if (imgSrc) {
                $('#mainProductImage').fadeOut(200, function () { $(this).attr('src', imgSrc).fadeIn(200); });
            }
        });
    }, 500);

    /* ---- Capacity selector ---- */
    $('.capacity-btn').on('click', function (e) {
        e.preventDefault();
        $('.capacity-btn').removeClass('active');
        $(this).addClass('active');
    });

    /* ---- FAQ accordion ---- */
    window.toggleFaqCol = function (el) {
        var $q    = $(el);
        var $body = $q.next('.faq-col-body');
        var $tog  = $q.find('.faq-tog');
        if ($body.is(':hidden')) {
            $body.slideDown(250);
            $tog.text('−');
        } else {
            $body.slideUp(250);
            $tog.text('+');
        }
    };

});
</script>
