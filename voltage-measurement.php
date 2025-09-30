<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Voltage Measurement</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item"><a href="wiring-diagrams-explained.php">Wiring Diagrams</a></li>
            <li class="breadcrumb-item active text-primary">Voltage Measurement</li>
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
                        <h2 class="mb-4">Voltage Measurement</h2>
                        
                        <h4 class="mt-4">How to Measure Voltage</h4>
                        
                        <p>To measure voltage across any load, first connect the probes of multimeter to the voltage terminal as shown in right image. Then connect the leads across the load as shown in left image.</p>
                        
                        <div class="row my-4">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Connecting Leads to Load</h5>
                                        <img src="img/VoltageMeasurement 001.webp" alt="Connecting leads across the load" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Multimeter Probe Connection</h5>
                                        <img src="img/flukevoltageprobe.webp" alt="Connecting probes to voltage terminal" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <p>In above example to measure voltage, we have connected a voltmeter parallel to it which shows the voltage across the load.</p>
                        
       
                        
                        <h4 class="mt-4">Voltmeter Connections</h4>
                        
                        <p>Voltmeter has two probes:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">First Probe</h5>
                                        <p>Connected to live wire</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">Second Probe</h5>
                                        <p>Connected to neutral wire</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Understanding Voltage Measurement</h4>
                        
                        <p>Voltage in terms of differential potential is measured by voltmeter.</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Important Technical Note</h5>
                                <p class="mb-0">It is to mention that no current flows through the probes in voltage measurement because voltage terminals act as open circuit (Very high impedance).</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Key Points to Remember</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Voltage is always measured in parallel with the load</li>
                                    <li class="list-group-item">Voltmeter has very high input impedance to minimize loading effect</li>
                                    <li class="list-group-item">Proper polarity must be observed when connecting probes</li>
                                    <li class="list-group-item">Select appropriate voltage range on the multimeter</li>
                                    <li class="list-group-item">Ensure safety by checking equipment before making connections</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/wiring-diagrams-explained/voltage-measurement/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Voltage Measurement Guide
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Measurement Equipment</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="dtm-1.php">DTM-1 Digital Temperature Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="spea-1.php">SPEA-1 Harmonic Analyzer</a>
                            </li>
                            <li class="list-group-item">
                                <a href="thdpm-1.php">THDPM-1 Total Harmonic Distortion Power Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="dpa-1.php">DPA-1 Digital Power Analyzer</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Related Guides</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="wiring-diagrams-explained.php">Wiring Diagrams Explained</a>
                            </li>
                            <li class="list-group-item">
                                <a href="current-measurement.php">Current Measurement</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-setup.php">Testing Setup Guide</a>
                            </li>
                            <li class="list-group-item">
                                <a href="measure-ripple-dc-power-supply.php">Ripple Measurement Guide</a>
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
                                <a href="img/voltage-measurement-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Voltage Measurement Guide
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/multimeter-usage.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Multimeter Usage Guide
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/safety-procedures.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Safety Procedures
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