<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Working Modes Of SDPA-3</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Equipments</a></li>
            <li class="breadcrumb-item"><a href="solar-dc-power-analyser-3.php">Solar DC Power Analyser - 3</a></li>
            <li class="breadcrumb-item active text-primary">Working Modes</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- SDPA-3 Working Modes Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">Working Modes Of SDPA-3</h1>
                <p class="mb-4">The SDPA-3 Solar DC Power Analyser has 8 distinct working modes to test various solar power system configurations and scenarios.</p>
                
                <div class="mb-4">
                    <h3>Mode 1: Solar to Battery Charging</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-sun me-2 text-warning"></i> Solar Power ON</li>
                                <li><i class="fas fa-plug me-2 text-danger"></i> Load OFF or disconnected</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E1 shows charging efficiency</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 1.webp" class="img-fluid rounded" alt="Mode 1: Solar to Battery Charging">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 2: Solar to Battery Charging & Load ON</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-sun me-2 text-warning"></i> Solar supply power to battery and load both</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E1 shows battery charging efficiency</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E2 shows battery to load efficiency</li>
                                <li><i class="fas fa-plug me-2 text-primary"></i> E3 shows load efficiency with solar + battery</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 2.webp" class="img-fluid rounded" alt="Mode 2: Solar to Battery Charging & Load ON">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 3: Solar and Battery Supply Power to Load</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-sun me-2 text-warning"></i> Solar ON and Battery discharge</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E1 shows battery to solar efficiency</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E2 shows battery to load efficiency</li>
                                <li><i class="fas fa-plug me-2 text-primary"></i> E3 shows load efficiency with solar + battery</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 3.webp" class="img-fluid rounded" alt="Mode 3: Solar and Battery Supply Power to Load">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 4: Battery to Load</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-sun me-2 text-secondary"></i> Solar OFF or disconnected</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> Battery power supply to the load</li>
                                <li><i class="fas fa-battery-half me-2 text-success"></i> E2 shows battery to load efficiency</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 5.webp" class="img-fluid rounded" alt="Mode 4: Battery to Load">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 5: Solar to Load</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-sun me-2 text-warning"></i> Solar power supply to the load</li>
                                <li><i class="fas fa-plug me-2 text-primary"></i> E3 shows solar to load efficiency</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 7.webp" class="img-fluid rounded" alt="Mode 5: Solar to Load">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 6: Battery Discharge when Solar & Load both OFF</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-battery-half me-2 text-success"></i> Battery Connected and solar & load OFF</li>
                                <li><i class="fas fa-battery-empty me-2 text-danger"></i> Battery discharge due to driver power consumption</li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="img/mode 6.webp" class="img-fluid rounded" alt="Mode 6: Battery Discharge when Solar & Load both OFF">
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 7: All are OFF</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-plug me-2 text-secondary"></i> All are disconnected with meter</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Mode 8: Error</h3>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-exclamation-triangle me-2 text-danger"></i> The error shows when Terminal Connection not proper</li>
                                <li><i class="fas fa-exclamation-circle me-2 text-warning"></i> Modes show an error when condition not match</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="img/solar-system-power-testing-modes.pdf" target="_blank" class="btn btn-primary"><i class="fas fa-download me-2"></i>Solar system power testing modes pdf</a>
                </div>
                
                <div class="mt-4">
                    <a href="solar-dc-power-analyser-3.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back to SDPA-3 Main Page</a>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">SDPA-3 Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="img/SDPA-3_manual.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> SDPA-3 User Manual</a></li>
                        <li class="mb-3"><a href="img/SDPA-3_datasheet.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> SDPA-3 Datasheet</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> SDPA-3 Tutorial Videos</a></li>
                        <li class="mb-3"><a href="modes.php" class="text-decoration-none"><i class="fas fa-cog me-2"></i> Working Modes Of SDPA-3</a></li>
                        <li><a href="img/solar-system-power-testing-modes.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-file-pdf me-2"></i> Solar System Power Testing Modes PDF</a></li>
                    </ul>
                </div>
                
                <div class="bg-light p-4 rounded mt-4">
                    <h4 class="mb-4">Related Products</h4>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/product1.png" class="img-fluid rounded" style="width: 80px;" alt="DTM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">DTM-1</h6>
                            <p class="mb-0">Digital Tester for LED Drivers</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/thdpm meter(1).webp" class="img-fluid rounded" style="width: 80px;" alt="THDPM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">THDPM-1</h6>
                            <p class="mb-0">Total Harmonics Distortion Power Meter</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <img src="img/sdpa-3.jpg" class="img-fluid rounded" style="width: 80px;" alt="SDPA-3">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">SDPA-3</h6>
                            <p class="mb-0">Solar DC Power Analyser</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- SDPA-3 Working Modes Content End -->

<?php include 'footer.php'; ?>