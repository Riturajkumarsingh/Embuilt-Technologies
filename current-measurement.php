<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Current Measurement</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item"><a href="wiring-diagrams-explained.php">Wiring Diagrams</a></li>
            <li class="breadcrumb-item active text-primary">Current Measurement</li>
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
                        <h2 class="mb-4">Current Measurement</h2>
                        
                        <h4 class="mt-4">How to Measure Current</h4>
                        
                        <p>Current can be measured by adding an ammeter in path of electrical circuit.</p>
                        
                        <div class="row my-4">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Ammeter in Circuit Path</h5>
                                        <img src="img/CurrentMeasurementt 001.webp" alt="Ammeter connected in circuit path" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Probe Position</h5>
                                        <img src="img/flukecurrentprobe.webp" alt="Probes position in current measurement" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <p>In above example to measure current we have cut the wire and pass through the Ammeter. In ammeter current sensor/Shunt is used to measure current.</p>
                        
                  
                        
                        <h4 class="mt-4">Ammeter Connections</h4>
                        
                        <p>Right image show the probes position in current measurement. In current measurement ideal multimeter or ammeter acts as short circuit means no voltage drop occurs across connected probes.</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Technical Note</h5>
                                <p class="mb-0">In an ideal ammeter, the resistance is zero, which means it acts as a short circuit and does not affect the circuit being measured.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Key Points to Remember</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Current is always measured in series with the load</li>
                                    <li class="list-group-item">The circuit must be broken to insert the ammeter</li>
                                    <li class="list-group-item">Ammeter has very low internal resistance</li>
                                    <li class="list-group-item">Select appropriate current range on the multimeter</li>
                                    <li class="list-group-item">Observe proper polarity when connecting probes</li>
                                    <li class="list-group-item">Ensure safety by turning off power before making connections</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Types of Current Measurement</h4>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Direct Measurement</h5>
                                        <p>Using ammeter in series with the circuit</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Indirect Measurement</h5>
                                        <p>Using clamp meter or current transformer</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/wiring-diagrams-explained/current-measurement/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Current Measurement Guide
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
                                <a href="voltage-measurement.php">Voltage Measurement</a>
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
                                <a href="img/current-measurement-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Current Measurement Guide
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