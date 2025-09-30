<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Testing Setup</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Testing Setup</li>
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
                        <h2 class="mb-4">Testing Setup</h2>
                        
                        <p class="lead">To start testing of LED Driver We need to have below setup:</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Test and Measurement Instrument with Harmonics Measurement</li>
                                    <li class="list-group-item">Testing LED Device with Specifications</li>
                                    <li class="list-group-item">Computer</li>
                                    <li class="list-group-item">Wires or Connecting Probe</li>
                                    <li class="list-group-item">AC Power Supply</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Our Setup</h4>
                        
                        <p>We are using DTM-1 which is developed and manufactured by Embuilt Technologies. You can also use other single Phase Power Analyzers from Fluke or Yokogawa. We have taken DTM-1 because it has some advanced features which make testing easier.</p>
                        
                        <p>We have taken 0.5 Watt LED bulb for testing. Generally, low watt devices are not tested by some instruments and 0.5 Wattage led bulbs are used widely as a night lamp.</p>
                        
                        <p>Both SD Card and Computer (You can use one of them or both).</p>
                        
                        <p>Connecting Probe is used.</p>
                        
                        <p>Single Phase Variac for variable power supply.</p>
                        
                        <h4 class="mt-4">Testing and Measurement Instrument (DTM-1)</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/DTM meter new4.webp" alt="DTM-1 Testing Setup" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>We have taken DTM-1 which is manufactured by Embuilt Technologies for testing of LED Drivers/SMPS/Single Phase AC devices with harmonics.</p>
                        
                        <p>It has various parameters:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item">AC Volt</li>
                                    <li class="list-group-item">AC Amps</li>
                                    <li class="list-group-item">AC Watt</li>
                                    <li class="list-group-item">PF</li>
                                    <li class="list-group-item">Frequency</li>
                                    <li class="list-group-item">Voltage THD</li>
                                    <li class="list-group-item">Amps THD</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item">Voltage and Current Harmonics up to 55th Level</li>
                                    <li class="list-group-item">DC Volt</li>
                                    <li class="list-group-item">DC Amps</li>
                                    <li class="list-group-item">DC Watt and Efficiency</li>
                                    <li class="list-group-item">Advanced parameters such as Crest Factor, Form Factor, Peak, Average and RMS of Voltage and Current</li>
                                    <li class="list-group-item">Internal memory to Support for Reporting and Data Logging</li>
                                </ul>
                            </div>
                        </div>
                        
                        <p>For more details visit <a href="http://www.embuilt.com" target="_blank">www.embuilt.com</a>.</p>
                        
                        <p>You can also use other power analyzers such as Yokogawa WT310.</p>
                        
                        <h4 class="mt-4">Alarm Limit Specifications</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/DTM-1 Connection.webp" alt="Alarm Limit Specifications" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">To Start Testing</h4>
                        
                        <p>To start testing first we specify the testing parameters Limits and enter in the software provided with DTM-1.</p>
                        
                        <h4 class="mt-4">Connection Diagram</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/DTM-1 Connection.webp" alt="Testing Connection Diagram" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Note:</strong> (Optional) Connect Software with DTM-1 to insert the testing model limits. This is one time requirement. Once the model limits are saved in DTM-1, it will not remove on system off. It will store in DTM-1 permanent memory. It can be replaced by another using software.</p>
                            </div>
                        </div>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Important:</strong> Insert Pen-drive in its slot. All production reports on write button click or automatic (as setting) will save here.</p>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/testing-types/testing-setup/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Setup Guide
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Comments Section -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Leave a Reply</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">You must be <a href="#">logged in</a> to post a comment.</p>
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
                                <a href="spea-1.php">SPEA-1 Harmonic Analyzer</a>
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
                                <a href="img/dtm-1-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>DTM-1 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/testing-setup-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Testing Setup Procedure
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/connection-diagram.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Connection Diagram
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