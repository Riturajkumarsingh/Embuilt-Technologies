<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Testing of Laptop Adapter</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Laptop Adapter</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="mb-4">Testing of Laptop Adapter</h2>
                        
                        <p class="lead">We have taken a laptop adapter for testing using DTM-1.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Specifications are as below:</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Input:</strong> 100-240 Volts 1.5A</li>
                                    <li class="list-group-item"><strong>Output:</strong> 19Volts 3.42A</li>
                                </ul>
                            </div>
                        </div>
                        
                        <p>We have made the testing specifications as below:</p>
                        
                        <div class="text-center my-4">
                            <img src="img/adapter.webp" alt="Testing Specifications" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the software we have set the limits according to the requirements as below:</p>
                        
                        <div class="text-center my-4">
                            <img src="img/laptopadapter.webp" alt="Software Limits" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Setup</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/softwaresettings.webp" alt="Setup" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>We have connected a laptop as load.</p>
                        
                        <h4 class="mt-4">Main Page (AC+DC+THD)</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/setup.webp" alt="Main Page" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>This page shows AC- Voltage, Current, Watt and current THD % in first column. Second column shows DC Voltage, Current, Watt and Efficiency.</p>
                        
                        <div class="alert alert-info">
                            <p>We have see here that efficiency of this laptop adapter is 90.77% whereas Current THD is 35.27%.</p>
                        </div>
                        
                        <h4 class="mt-4">AC Parameters</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/DCParameters.webp" alt="AC Parameters" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>This page shows AC parameters. On first column it shows voltage, current, watt and frequency.</p>
                        
                        <p>Second column shows Vthd%, Athd% and NET THD.</p>
                        
                        <h4 class="mt-4">DC Parameters</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/DCParameters.webp" alt="DC Parameters" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>This page shows DC Voltage, Current, Watt and Efficiency.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/laptop-adapter-production-data.csv" class="btn btn-primary">
                                <i class="fas fa-file-csv me-2"></i>Download Production Data
                            </a>
                        </div>
                        
                        <p>Below file contains production data for laptop adapter saved in the pendrive.</p>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/testing-of-laptop-adapter/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Test Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Testing Equipment</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="dtm-1.php">DTM-1 Digital Temperature Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="thdpm-1.php">THDPM-1 Total Harmonic Distortion Power Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="prpt-16.php">PRPT-16 Programmable Relay Protection Tester</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Related Tests</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="testing-of-12-watt-led-driver.php">Testing of 12 Watt LED Driver</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-0-5-watt-led-bulb.php">Testing of 0.5 Watt LED Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-4-watt-led-bulb.php">Testing of 4 Watt LED Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-14-watt-incandescent-bulb.php">Testing of 14 Watt Incandescent Bulb</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Resources</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="img/dtm-1-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>DTM-1 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/laptop-adapter-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Laptop Adapter Testing Procedure
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Content End -->

<?php include 'footer.php'; ?>