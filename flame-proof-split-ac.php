<?php include 'header.php';?>
<title>Flame Proof Split AC for Hazardous Areas | Frizcool India</title>

<meta name="description" content="I-Friz Cool (I) PVT. LTD. provides flame proof split air conditioners designed for hazardous and industrial environments. Reliable, energy-efficient, and explosion-proof cooling solutions for industrial spaces.">
<meta name="keywords" content="Flame Proof Split AC from 1 to 4 TR, built in India since 1996 for oil and gas, chemical and pharma sites. Get specs and a quote from Frizcool.">
<link rel="canonical" href="https://frizcoolindia.com/flame-proof-split-ac">

<style>
/* ---- Hero ---- */
.fp-label {
    color: #f38446;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.fp-label::before {
    content: '';
    display: inline-block;
    width: 32px;
    height: 2px;
    background: #f38446;
    flex-shrink: 0;
}
.fp-hero-title {
    font-size: 36px;
    font-weight: 800;
    color: #0a2540;
    line-height: 1.2;
    margin-bottom: 14px;
}
.fp-feature-row {
    display: flex;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    margin: 20px 0;
}
.fp-feature-item {
    flex: 1;
    text-align: center;
    padding: 14px 10px;
    border-right: 1px solid #e0e0e0;
}
.fp-feature-item:last-child { border-right: none; }
.fp-feature-item img { width: 32px; margin-bottom: 6px; display: block; margin-left: auto; margin-right: auto; }
.fp-feature-item p { font-size: 12px; font-weight: 600; margin: 0; color: #0a2540; line-height: 1.3; }

/* Capacity */
.fp-capacity-label { font-weight: 700; color: #0a2540; font-size: 15px; margin-bottom: 10px; }
.capacity-selector { display: flex; gap: 8px; flex-wrap: wrap; }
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
.fp-btn-outline-o {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 24px;
    background: #fff;
    color: #f38446;
    font-weight: 700;
    font-size: 15px;
    border: 1.5px solid #f38446;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s;
}
.fp-btn-outline-o:hover { background: #f38446; color: #fff; text-decoration: none; }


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
.fp-section-title h2 {
    font-size: 26px !important;
    font-weight: 700;
    color: #0a2540;
    margin: 0;
}

/* ---- Overview feature icons ---- */
.fp-feat-icons {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
    text-align: center;
}
.fp-feat-icon-item {
    background: #fafafa;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 20px 10px;
}
.fp-feat-icon-item img { width: 44px; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto; }
.fp-feat-icon-item p { font-size: 12px; font-weight: 600; color: #0a2540; margin: 0; line-height: 1.4; }

/* ---- Spec table ---- */
.fp-spec-table { width: 100%; border-collapse: collapse; font-size: 15px; }
.fp-spec-table thead tr { background: #f38446; color: #fff; }
.fp-spec-table th { padding: 10px 16px; font-weight: 600; text-align: left; }
.fp-spec-table td { padding: 9px 16px; border-bottom: 1px solid #eee; }
.fp-spec-table tr:nth-child(even) td { background: #fdf8f5; }
.fp-spec-table td:first-child { font-weight: 600; color: #0a2540; }

/* CTA box inside specs */
.fp-cta-box {
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    padding: 32px 24px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
}
.fp-cta-box img { width: 56px; margin-bottom: 14px; }
.fp-cta-box h4 { font-size: 17px; font-weight: 700; color: #0a2540; margin-bottom: 8px; }
.fp-cta-box p { font-size: 14px; color: #666; margin-bottom: 20px; }
.fp-cta-box a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 20px;
    border: 1.5px solid #f38446;
    border-radius: 6px;
    color: #f38446;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s;
}
.fp-cta-box a:hover { background: #f38446; color: #fff; text-decoration: none; }

/* ---- Industry cards ---- */
.industry-card-ph {
    width: 100%;
    height: 160px;
    border-radius: 8px;
    margin-bottom: 12px;
    overflow: hidden;
}
.industry-card-ph img { width: 100%; height: 100%; object-fit: cover; display: block; }
.ic-row { display: flex; gap: 10px; align-items: flex-start; }
.ic-row img { width: 30px; flex-shrink: 0; margin-top: 2px; }
.ic-row h5 { font-size: 14px; font-weight: 700; color: #0a2540; margin: 0 0 4px; }
.ic-row p { font-size: 13px; color: #666; margin: 0; line-height: 1.5; }

/* ---- Why Choose (dark) ---- */
.fp-why-section { background: #0a2540; padding: 36px 0; }
.fp-why-title { color: #fff; font-size: 34px; font-weight: 800; line-height: 1.2; margin-bottom: 0; }
.fp-why-title span { color: #f38446; }
.fp-why-divider { width: 40px; height: 3px; background: #f38446; margin-top: 16px; }
.fp-why-card { display: flex; gap: 16px; align-items: flex-start; }
.fp-why-card img { width: 42px; flex-shrink: 0; }
.fp-why-card h4 { color: #fff !important; font-size: 16px; font-weight: 700; margin-bottom: 6px; }
.fp-why-card p { color: rgba(255,255,255,0.72); font-size: 14px; margin: 0; line-height: 1.6; }
.fp-why-links { color: rgba(255,255,255,0.75); font-size: 14px; margin-top: 16px; }
.fp-why-links a { color: #f38446; font-weight: 600; text-decoration: none; }
.fp-why-links a:hover { text-decoration: underline; }

/* ---- FAQ 2-col ---- */
.faq-col-item { border-bottom: 1px solid #e8e8e8; }
.faq-col-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    cursor: pointer;
}
.faq-col-question h5 {
    margin: 0;
    font-size: 15px;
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
.faq-col-body { padding: 0 24px 15px 0; color: #555; font-size: 15px; display: none; line-height: 1.7; }

/* ---- Bottom CTA ---- */
.fp-bottom-cta {
    background: #f38446;
    padding: 52px 0;
    position: relative;
    overflow: hidden;
}
.fp-bottom-cta::after {
    content: '';
    position: absolute;
    right: 40px;
    bottom: 0;
    width: 220px;
    height: 100%;
    background: rgba(255,255,255,0.08);
    clip-path: polygon(30% 100%, 50% 60%, 70% 80%, 90% 40%, 100% 55%, 100% 100%);
}
.fp-doc-icon {
    width: 54px;
    height: 54px;
    border: 2px solid rgba(255,255,255,0.55);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.fp-bottom-cta h2 { color: #fff !important; font-size: 26px; font-weight: 700; margin-bottom: 8px; }
.fp-bottom-cta p { color: rgba(255,255,255,0.88); font-size: 14px; margin: 0; line-height: 1.6; }
.fp-btn-wht {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border: 2px solid rgba(255,255,255,0.75);
    border-radius: 6px;
    color: #fff;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s;
}
.fp-btn-wht:hover { background: rgba(255,255,255,0.18); color: #fff; text-decoration: none; }
.fp-cta-divider { width: 1px; height: 70px; background: rgba(255,255,255,0.35); }

@media (max-width: 991px) {
    .fp-feat-icons { grid-template-columns: repeat(3, 1fr); }
    .fp-cta-divider { display: none; }
    .fp-tabs-inner { gap: 0; }
}
@media (max-width: 576px) {
    .fp-hero-title { font-size: 26px; }
    .fp-feat-icons { grid-template-columns: repeat(2, 1fr); }
    .fp-cta-row { flex-direction: column; }
    .fp-btn-primary, .fp-btn-outline-o { text-align: center; justify-content: center; }
    .fp-bottom-cta h2 { font-size: 20px; }
}
</style>

<?php include 'navbar.php';?>
<!-- content begin -->

<!-- ===================== HERO ===================== -->
<section id="subheader">
    <div class="container relative z-index-1000 mv-pt-100 pb-3">
        <ul class="crumb pb-50">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li class="active">Flame Proof Split AC</li>
        </ul>
        <div class="row g-4 gx-5 align-items-center pt-5">
            <!-- Product image carousel -->
            <div class="col-lg-6">
                <div class="bg-color-3 relative overflow-hidden rounded-20px mb-4 p-3 pb-4">
                    <div class="text-center">
                        <img id="mainProductImage" src="img/products/flame-proof-split-ac-pd/1.png" class="w-80" alt="Flame Proof Split AC">
                    </div>
                    <div class="col-lg-12">
                        <div class="owl-custom-nav menu-float px-5" data-target="#img-carousel">
                            <a class="btn-next"></a>
                            <a class="btn-prev"></a>
                            <div id="img-carousel" class="owl-carousel owl-theme owl-4-margin-15">
                                <div class="item">
                                    <a href="img/products/flame-proof-split-ac-pd/1.png" class="image-popup d-block hover carousel-thumb" data-image="img/products/flame-proof-split-ac-pd/1.png">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2"><h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4></div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-split-ac-pd/1.png" class="img-fluid hover-scale-1-2" alt="">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-split-ac-pd/4.png" class="image-popup d-block hover carousel-thumb" data-image="img/products/flame-proof-split-ac-pd/4.png">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2"><h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4></div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-split-ac-pd/4.png" class="img-fluid hover-scale-1-2" alt="">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-split-ac-pd/2.png" class="image-popup d-block hover carousel-thumb" data-image="img/products/flame-proof-split-ac-pd/2.png">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2"><h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4></div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-split-ac-pd/2.png" class="img-fluid hover-scale-1-2" alt="">
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="img/products/flame-proof-split-ac-pd/3.png" class="image-popup d-block hover carousel-thumb" data-image="img/products/flame-proof-split-ac-pd/3.png">
                                        <div class="relative overflow-hidden rounded-10">
                                            <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2"><h4 class="mb-0 hover-scale-in-3"><i class="fa fa-search-plus"></i></h4></div>
                                            <div class="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>
                                            <img src="img/products/flame-proof-split-ac-pd/3.png" class="img-fluid hover-scale-1-2" alt="">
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
                <p class="fp-label">Industrial Cooling Solutions</p>
                <h1 class="fp-hero-title">Flame Proof Split AC for Hazardous Areas</h1>
                <p style="color:#555; font-size:15px; line-height:1.75; margin-bottom:0;">A Flame Proof Split AC keeps control rooms, labs and process areas cool where a single spark could ignite gas or vapour. Frizcool has built flameproof cooling in India since 1996, and our Flame Proof Split AC comes in 1, 1.5, 2, 3 and 4 TR.<br>For rooms outside the hazardous zone, our <a href="industrial-ac.php" style="color:#f38446; font-weight:600;">Industrial AC</a> does the job at a lower cost.</p>

                <div class="fp-feature-row">
                    <div class="fp-feature-item">
                        <img src="img/products/flame-proof-split-ac-pd/i1.png" alt="">
                        <p>Flameproof Design</p>
                    </div>
                    <div class="fp-feature-item">
                        <img src="img/products/flame-proof-split-ac-pd/i5.png" alt="">
                        <p>Energy-Efficient Operation</p>
                    </div>
                    <div class="fp-feature-item">
                        <img src="img/products/flame-proof-split-ac-pd/i3.png" alt="">
                        <p>Enhanced Airflow</p>
                    </div>
                </div>

                <p class="fp-capacity-label">Select Cooling Capacity</p>
                <div class="capacity-selector">
                    <a href="#" class="capacity-btn">1 TR</a>
                    <a href="#" class="capacity-btn active">1.5 TR</a>
                    <a href="#" class="capacity-btn">2 TR</a>
                    <a href="#" class="capacity-btn">3 TR</a>
                    <a href="#" class="capacity-btn">4 TR</a>
                </div>

                <div class="fp-cta-row">
                    <a href="https://frizcoolindia.com/request-a-quote.php" class="fp-btn-primary">Request a Quote &rarr;</a>
                    <a href="#" class="fp-btn-outline-o"><i class="fa fa-download"></i> Download Brochure</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ===================== OVERVIEW ===================== -->
<section id="overview" style="padding:30px 0;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <div class="fp-section-title"><h2>What is a Flame Proof Split AC?</h2></div>
                <p style="color:#555; line-height:1.8; margin-bottom:0;">It is a split AC, with an indoor and an outdoor unit, whose compressor, fan motors, switches and wiring are housed in flameproof "Ex d" enclosures. People also call it an explosion proof split AC. A normal split AC should never be used in a classified hazardous area.</p>
            </div>
            <div class="col-lg-7">
                <div class="fp-feat-icons">
                    <div class="fp-feat-icon-item">
                        <img src="img/products/flame-proof-split-ac-pd/i1.png" alt="">
                        <p>Flameproof Design</p>
                    </div>
                    <div class="fp-feat-icon-item">
                        <img src="img/products/flame-proof-split-ac-pd/i2.png" alt="">
                        <p>Dual Unit Design</p>
                    </div>
                    <div class="fp-feat-icon-item">
                        <img src="img/products/flame-proof-split-ac-pd/i5.png" alt="">
                        <p>Energy Efficient</p>
                    </div>
                    <div class="fp-feat-icon-item">
                        <img src="img/products/flame-proof-split-ac-pd/i4.png" alt="">
                        <p>Reliable Cooling</p>
                    </div>
                    <div class="fp-feat-icon-item">
                        <img src="img/products/flame-proof-split-ac-pd/i3.png" alt="">
                        <p>Enhanced Airflow</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SPECIFICATIONS ===================== -->
<section id="specifications" style="background:#fafafa; padding:30px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>Flame Proof Split AC Specifications</h2></div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-8">
                <table class="fp-spec-table">
                    <thead>
                        <tr>
                            <th style="width:40%;">Specification</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Cooling capacity</td><td>1, 1.5, 2, 3 and 4 TR</td></tr>
                        <tr><td>Temperature setpoint</td><td>18&deg;C to 30&deg;C</td></tr>
                        <tr><td>Operating range</td><td>Indoor -10&deg;C to 50&deg;C, Outdoor -10&deg;C to 55&deg;C</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4 d-flex">
                <div class="fp-cta-box w-100">
                    <img src="img/products/flame-proof-split-ac-pd/i1.png" alt="">
                    <h4>Need another capacity?</h4>
                    <p>Request a quote and our engineers will size it for you.</p>
                    <a href="https://frizcoolindia.com/request-a-quote.php">Request a Quote &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== APPLICATIONS ===================== -->
<section id="applications" style="padding:60px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>Where a Flame Proof Split AC is Used</h2></div>
        <p style="color:#555; margin-bottom:28px; font-size:15px;">Our units cool rooms in oil and gas refineries and terminals, chemical and petrochemical plants, pharma solvent areas, paint plants, power plants and defence stores.</p>
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#f5e8d0;">
                    <img src="img/products/blower/oil-gas-photo.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i1.png" alt="">
                    <div><h5>Oil &amp; Gas</h5><p>Refineries, terminals and offshore platforms.</p></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#d8e8f5;">
                    <img src="img/products/blower/chemical-petrochemical-photo.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i2.png" alt="">
                    <div><h5>Chemical &amp; Petrochemical</h5><p>Process plants and solvent-handling areas.</p></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#e8f5e8;">
                    <img src="img/products/blower/pharma-paint-photo.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i3.png" alt="">
                    <div><h5>Pharma &amp; Paint</h5><p>Solvent rooms, spray booths and paint plants.</p></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#e8e8f5;">
                    <img src="img/products/blower/power-plants-photo.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i4.png" alt="">
                    <div><h5>Power Plants</h5><p>Control rooms and switchgear areas in power stations.</p></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#f0ede8;">
                    <img src="img/products/blower/defence-stores-photo.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i5.png" alt="">
                    <div><h5>Defence Stores</h5><p>Ammunition and fuel storage facilities.</p></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="industry-card-ph" style="background:#e8f0e8;">
                    <img src="img/products/blower/Modern Fertilizer plant Exterior.png" alt="">
                </div>
                <div class="ic-row">
                    <img src="img/products/flame-proof-split-ac-pd/i3.png" alt="">
                    <div><h5>Fertilizer Plants</h5><p>Ammonia and urea processing areas with toxic gas risks.</p></div>
                </div>
            </div>
        </div>
        <p class="mt-4" style="color:#555; font-size:15px;">For ships, see our <a href="marine-package-ac.php" style="color:#f38446; font-weight:600;">Marine Package AC</a>. For bigger rooms, our <a href="flame-proof-ducted-ac.php" style="color:#f38446; font-weight:600;">Flame Proof Ducted AC</a> runs from 5 to 11 TR.</p>
    </div>
</section>

<!-- ===================== WHY FRIZCOOL ===================== -->
<section id="why-frizcool" class="fp-why-section">
    <div class="container">
        <div class="row g-3 align-items-start">
            <div class="col-lg-3">
                <h2 class="fp-why-title">Why Choose<br><span>Frizcool</span></h2>
                <div class="fp-why-divider"></div>
            </div>
            <div class="col-lg-9">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="fp-why-card">
                            <img src="img/products/flame-proof-split-ac-pd/i2.png" alt="">
                            <div>
                                <h4>Since 1996</h4>
                                <p>Close to 30 years of building flameproof cooling in Navi Mumbai.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="fp-why-card">
                            <img src="img/products/flame-proof-split-ac-pd/i3.png" alt="">
                            <div>
                                <h4>Full Hazardous Area Range</h4>
                                <p>Flame Proof Shelter HVAC, Flame Proof Chillers and Flame Proof Cold Rooms.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="fp-why-card">
                            <img src="img/products/flame-proof-split-ac-pd/i4.png" alt="">
                            <div>
                                <h4>Spares and Support</h4>
                                <p>Parts through our Tools and Spares range. [CONFIRM: installation and AMC.]</p><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12" style="margin-top:-20px;">
                <p class="fp-why-links" style="margin:0; white-space:nowrap;">Learn more <a href="about-us.php">about Frizcool</a> or see all our <a href="air-conditioners.php">air conditioners</a>.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FAQs ===================== -->
<section id="faqs" style="padding:30px 0;">
    <div class="container">
        <div class="fp-section-title"><h2>FAQs about Flame Proof Split AC</h2></div>
        <div class="col-12 mt-1">
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h5>Which zones can a Flame Proof Split AC be used in?</h5>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">Zone 1 and Zone 2 gas areas. It is not meant for Zone 0. [CONFIRM: zones on Frizcool's certificate.]</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h5>What capacities does the Frizcool Flame Proof Split AC come in?</h5>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">1, 1.5, 2, 3 and 4 TR. Above 4 TR, choose our <a href="flame-proof-ducted-ac.php" style="color:#f38446; font-weight:600;">Flame Proof Ducted AC</a> (5 to 11 TR).</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h5>Do I need PESO approval for a Flame Proof Split AC?</h5>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">Yes, for hazardous areas under the Petroleum Rules. Flameproof units made in India also need a BIS licence. Always ask for the certificate copies.</div>
            </div>
            <div class="faq-col-item">
                <div class="faq-col-question" onclick="toggleFaqCol(this)">
                    <h5>Can I convert a normal split AC into a flameproof one?</h5>
                    <span class="faq-tog">+</span>
                </div>
                <div class="faq-col-body">No. A flameproof unit is designed, tested and certified as a whole, and add-on covers do not make a normal AC safe or legal.</div>
            </div>
           
        </div>
    </div>
</section>

<!-- ===================== BOTTOM CTA ===================== -->


</div>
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
