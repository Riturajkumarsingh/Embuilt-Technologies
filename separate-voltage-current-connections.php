<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Separate Voltage and Current Connections</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item"><a href="wiring-diagrams-explained.php">Wiring Diagrams</a></li>
            <li class="breadcrumb-item active text-primary">Separate Voltage/Current Connections</li>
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
                        <h2 class="mb-4">Separate Voltage and Current Connections</h2>
                        
                        <h4 class="mt-4">Understanding Separate Voltage and Current Connection</h4>
                        
                        <p>As we described in voltage measurement and current measurement:</p>
                        
                        <div class="row my-4">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">Current Measurement</h5>
                                        <p>To measure current, the wire is gone through the meter and then connected to the load.</p>
                                        <img src="img/volt-amp-5a connection.webp" alt="Current measurement through meter" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">Voltage Measurement</h5>
                                        <p>For voltage measurement, we have connected probes parallel to the load.</p>
                                        <img src="img/volt-amp-5a connection.webp" alt="Voltage measurement parallel to load" class="img-fluid rounded shadow mt-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <p>By measuring voltage and current, wattage will be calculated.</p>
                        
                     
                        
                        <h4 class="mt-4">Advantages of Separate Connections</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Eliminates interference between voltage and current measurements</li>
                                    <li class="list-group-item">Provides more accurate power calculations</li>
                                    <li class="list-group-item">Allows for independent optimization of each measurement path</li>
                                    <li class="list-group-item">Reduces measurement errors due to loading effects</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Video Explanation</h4>
                        
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">Separate Voltage and Current Connection</h5>
                                <p class="card-text">This video explained it:</p>
                                <a href="https://www.youtube.com/watch?v=example" class="btn btn-light" target="_blank">
                                    <i class="fas fa-play-circle me-2"></i>Watch Video Explanation
                                </a>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Separate Voltage and Current Connection with External Clamp CT</h4>
                
                        
                        <p>Using an external clamp CT (Current Transformer) for current measurement provides additional safety and convenience by eliminating the need to break the circuit for ammeter insertion.</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Key Benefits of Clamp CT Method</h5>
                                <ul class="mb-0">
                                    <li>No need to disconnect wiring for current measurement</li>
                                    <li>Enhanced safety during measurement</li>
                                    <li>Ability to measure high currents safely</li>
                                    <li>Non-intrusive measurement technique</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Implementation Guidelines</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item">Connect voltage probes directly across the load terminals</li>
                                    <li class="list-group-item">Insert current measuring device in series with the load</li>
                                    <li class="list-group-item">Ensure proper polarity for both measurements</li>
                                    <li class="list-group-item">Use appropriate range settings on measuring instruments</li>
                                    <li class="list-group-item">Verify connections before applying power</li>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/wiring-diagrams-explained/separate-voltage-and-current-connections/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Connection Guide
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
                                <a href="current-measurement.php">Current Measurement</a>
                            </li>
                            <li class="list-group-item">
                                <a href="source-load-connection.php">Source Load Connection</a>
                            </li>
                            <li class="list-group-item">
                                <a href="separate-ct-connection.php">Connection using Separate CT</a>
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
                                <a href="img/separate-connections-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Separate Connections Guide
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/measurement-connections.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Measurement Connections Reference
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