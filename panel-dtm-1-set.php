<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">DTM-1 Panel Set</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Equipments</a></li>
            <li class="breadcrumb-item"><a href="dtm-1.php">DTM-1</a></li>
            <li class="breadcrumb-item active text-primary">Panel Set</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- DTM-1 Panel Set Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">DTM-1 Panel Set</h1>
                <p class="mb-4">The DTM-1 Panel Set provides detailed information about the control panel layout and functionality of the DTM-1 Digital Tester.</p>
                
                <div class="mb-4">
                    <h3>Panel Overview</h3>
                    <div class="text-center mb-3">
                        <img src="img/dtm set.webp" class="img-fluid rounded" alt="DTM-1 Panel Diagram">
                    </div>
                    <p>The DTM-1 features an intuitive control panel designed for easy operation and clear display of measurement results.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Key Panel Components</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Display Screen:</strong> High-contrast LCD for clear parameter readings</li>
                                <li><strong>Navigation Keys:</strong> Intuitive buttons for menu navigation</li>
                                <li><strong>Function Buttons:</strong> Dedicated keys for common operations</li>
                                <li><strong>Power Button:</strong> Controls device on/off state</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Mode Selector:</strong> Switch between AC and DC measurement modes</li>
                                <li><strong>Range Controls:</strong> Adjust measurement ranges as needed</li>
                                <li><strong>Hold Button:</strong> Freeze current measurements on display</li>
                                <li><strong>Print/Export:</strong> Transfer data to external devices</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Display Information</h3>
                    <p>The panel display shows critical measurement parameters including:</p>
                    <ul>
                        <li>Voltage (V)</li>
                        <li>Current (A)</li>
                        <li>Power (W)</li>
                        <li>Power Factor (PF)</li>
                        <li>Frequency (Hz)</li>
                        <li>Harmonics (THD)</li>
                        <li>Efficiency (%)</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Indicator Lights</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><span class="badge bg-success me-2">●</span> Power ON</h5>
                                    <p class="card-text">Indicates the device is powered and operational</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><span class="badge bg-warning me-2">●</span> Measurement Active</h5>
                                    <p class="card-text">Shows when measurements are being taken</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><span class="badge bg-danger me-2">●</span> Error/Warning</h5>
                                    <p class="card-text">Alerts to potential issues or out-of-range measurements</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><span class="badge bg-info me-2">●</span> Data Ready</h5>
                                    <p class="card-text">Indicates data is available for export or printing</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Panel Navigation</h3>
                    <p>Navigating the DTM-1 panel:</p>
                    <ol>
                        <li>Use arrow keys to move through menu options</li>
                        <li>Press ENTER to select highlighted options</li>
                        <li>Press ESC to return to previous menus</li>
                        <li>Hold SET button for 3 seconds to access settings</li>
                    </ol>
                </div>
                
                <div class="mt-4">
                    <a href="dtm-1.php" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Back to DTM-1 Main Page</a>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">DTM-1 Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="img/DTM-1_Manual.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> DTM-1 User Manual</a></li>
                        <li class="mb-3"><a href="img/DTM-1_Catalog.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> DTM-1 Datasheet</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> DTM-1 Tutorial Video</a></li>
                        <li class="mb-3"><a href="panel-dtm-1-set.php" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> DTM-1 Panel Set</a></li>
                        <li class="mb-3"><a href="dtm-application-setting.php" class="text-decoration-none"><i class="fas fa-cog me-2"></i> DTM Application Setting</a></li>
                        <li class="mb-3"><a href="dtm-model-selection-setting.php" class="text-decoration-none"><i class="fas fa-sliders-h me-2"></i> DTM Model Selection Setting</a></li>
                        <li class="mb-3"><a href="dtm-buzzer-type-setting.php" class="text-decoration-none"><i class="fas fa-volume-up me-2"></i> DTM Buzzer Type Setting</a></li>
                        <li><a href="dtm-log-on-connect-setting.php" class="text-decoration-none"><i class="fas fa-plug me-2"></i> DTM Log On Connect Setting</a></li>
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
                            <img src="img/product2.jpg" class="img-fluid rounded" style="width: 80px;" alt="THDPM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">THDPM-1</h6>
                            <p class="mb-0">Total Harmonics Distortion Power Meter</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <img src="img/product3.jpg" class="img-fluid rounded" style="width: 80px;" alt="DPA-1i">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">DPA-1i</h6>
                            <p class="mb-0">Digital Power Analyzer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- DTM-1 Panel Set Content End -->

<?php include 'footer.php'; ?>