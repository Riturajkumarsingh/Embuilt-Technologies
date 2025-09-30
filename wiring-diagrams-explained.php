<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Wiring Diagrams Explained</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Wiring Diagrams</li>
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
                        <h2 class="mb-4">Wiring Diagrams Explained</h2>
                        
                        <p class="lead">For information we have added some content for:</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item">Voltage Measurement</li>
                                    <li class="list-group-item">Current Measurement</li>
                                </ol>
                            </div>
                        </div>
                        
                        <p>Different type of connections are used for measurement of voltage and current.</p>
                        
                        <p>Below are the connection types used for measurement:</p>
                        
                       
                        
                        <h4 class="mt-4">1. Separate Voltage/Current Connection</h4>
                        
                        <p>In this type of connection, voltage and current are measured using separate pathways. This method provides accurate measurements by eliminating interference between the voltage and current measurement circuits.</p>
                        
                      
                        
                        <h4 class="mt-4">2. Source Load Connection</h4>
                        
                        <p>The source load connection method involves connecting the measuring instrument between the power source and the load. This configuration is commonly used for power measurements where both voltage and current need to be monitored simultaneously.</p>
                      
                        
                        <h4 class="mt-4">3. Connection using Separate CT</h4>
                        
                        <p>Current Transformers (CTs) are used to measure high currents safely. In this connection method, a separate CT is used to isolate the current measurement circuit from the main power circuit, providing both safety and accuracy.</p>
                        
                   
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Important Notes:</h5>
                                <ul class="mb-0">
                                    <li>Proper connection techniques are essential for accurate measurements</li>
                                    <li>Always follow safety guidelines when working with electrical connections</li>
                                    <li>Choose the appropriate connection method based on your measurement requirements</li>
                                    <li>Ensure proper insulation and grounding when making connections</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/wiring-diagrams-explained/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Wiring Diagrams Guide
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
                                <a href="testing-setup.php">Testing Setup Guide</a>
                            </li>
                            <li class="list-group-item">
                                <a href="measure-ripple-dc-power-supply.php">Ripple Measurement Guide</a>
                            </li>
                            <li class="list-group-item">
                                <a href="short-circuit-protection-testing-equipment.php">Short Circuit Protection</a>
                            </li>
                            <li class="list-group-item">
                                <a href="how-to-test-led-driver-at-500-voltage.php">High Voltage Testing</a>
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
                                <a href="img/wiring-diagrams-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Wiring Diagrams Guide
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