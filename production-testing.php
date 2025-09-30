<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Production Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Production Testing</li>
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
                        <h2 class="mb-4">Production Testing</h2>
                        
                        <p class="lead">To start testing of LED Driver We need to have below setup:</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Test and Measurement Instrument with Harmonics Measurement</li>
                                    <li class="list-group-item">Testing LED Device with Specifications</li>
                                    <li class="list-group-item">Micro SD Card or Computer</li>
                                    <li class="list-group-item">Wires or Connecting Probe</li>
                                    <li class="list-group-item">AC Power Supply</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Our Setup</h4>
                        
                        <p>We are using SPEA-1 which is developed and manufactured by Embuilt Technologies. You can also use other single Phase Power Analyzers from Fluke or Yokogawa. We have taken SPEA-1 because it has some advanced features which makes testing easier.</p>
                        
                        <p>We have taken 0.5 Watt LED bulb for testing. Generally low watt devices are not tested by some instruments and 0.5 Watt led bulbs are used widely as night lamp.</p>
                        
                        <p>Both SD Card and Computer (You can use one of them or both).</p>
                        
                        <p>Connecting Probes are used.</p>
                        
                        <p>Single Phase Variac for variable power supply.</p>
                        
                   
                        
                        <h4 class="mt-4">Presentation for Production Testing</h4>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">Easy testing for SMPS LED Driver</h5>
                                <p class="card-text">From Embuilt Technologies</p>
                                <a href="img/production-testing-presentation.pdf" class="btn btn-light" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>View Presentation
                                </a>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Start Production Testing</h4>
                        
                        <p>Do the connections as per given in <a href="testing-setup.php">Testing Setup Page</a>.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Testing Process:</h5>
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item">Now connect the load. All parameter values will show on display.</li>
                                    <li class="list-group-item">If any parameter value goes beyond the limit SPEA-1 will indicate by status LED and also a Buzzer sound will enable.</li>
                                    <li class="list-group-item">If connected to software display value of that parameter will Red.</li>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Data Saving Options:</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>SD Card Method:</h6>
                                        <p>If you want to save the electrical parameter values in SD card select serial number and press write button. All data with Pass/Fail result and Serial no. will save in SD Card.</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Software Method:</h6>
                                        <p>If connected with software click on save button. All data will save in excel file with serial no and Pass/Fail result.</p>
                                    </div>
                                </div>
                                <p class="mb-0"><strong>Note:</strong> SD Card data is in .csv format which is accessed by using Microsoft EXCEL.</p>
                            </div>
                        </div>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Continuing the Process:</h5>
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item">Disconnect the load and connect the new load.</li>
                                    <li class="list-group-item">Again if parameters values are out of the set limits related LED and status LED will RED.</li>
                                    <li class="list-group-item">A buzzer sound will also On to take user attention.</li>
                                    <li class="list-group-item">Set serial no and press Write button to save data in SD Card.</li>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="alert alert-success">
                            <h5 class="alert-heading">Result</h5>
                            <p class="mb-0">By above procedure manufacturer can increase the production of LED Drivers with quality testing.</p>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/testing-types/how-to-test-led-devices/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Production Testing Guide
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
                                <a href="spea-1.php">SPEA-1 Harmonic Analyzer</a>
                            </li>
                            <li class="list-group-item">
                                <a href="dtm-1.php">DTM-1 Digital Temperature Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="thdpm-1.php">THDPM-1 Total Harmonic Distortion Power Meter</a>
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
                                <a href="testing-of-laptop-adapter.php">Testing of Laptop Adapter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-0-5-watt-led-bulb.php">Testing of 0.5 Watt LED Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="4-watt-led-bulb.php">Testing of 4 Watt LED Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="14-w-incandescent-bulb.php">Testing of 14 Watt Incandescent Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="tubelight.php">Testing of Tube Light</a>
                            </li>
                            <li class="list-group-item">
                                <a href="laptop-adapter.php">Testing of Laptop Adapter</a>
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
                                <a href="img/spea-1-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>SPEA-1 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/production-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Production Testing Procedure
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-setup.php">Testing Setup Guide</a>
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