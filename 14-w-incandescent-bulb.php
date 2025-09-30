<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">14 Watt Incandescent Bulb Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">14 Watt Incandescent Bulb</li>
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
                        <h2 class="mb-4">14 Watt Incandescent Bulb Testing</h2>
                        
                        <p class="lead">We are testing a 14 Watt Incandescent Bulb at 220 Volts Mains AC input. We are using Embuilt SPEA-1 to test the Bulb properties.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Specifications:</h5>
                                <p class="mb-0">230 Volts, 14 Watt</p>
                            </div>
                        </div>
                        
                        <div class="text-center my-4">
                            <img src="img/bulb.webp" alt="Incandescent Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Main Page of SPEA-1 for 14 Watt Incandescent Bulb Testing</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/14WattBulb.webp" alt="Main page of SPEA-1 for 14 Watt Incandescent Bulb Testing" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Test Results</h4>
                        
                        <p>When power is on the following results are found:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Vrms:</strong> 221.3 Volts</li>
                                    <li class="list-group-item"><strong>Arms:</strong> 63.58mA</li>
                                    <li class="list-group-item"><strong>Watt:</strong> 14.07Watt</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>VTHD%:</strong> 2.7%</li>
                                    <li class="list-group-item"><strong>ATHD%:</strong> 2.8%</li>
                                    <li class="list-group-item"><strong>V3rd Harmonics Value:</strong> 4.921 Volts</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Analysis:</strong> Here we can see that VTHD is 2.7% which means Input Supply has 2.7% distortion in Voltage.</p>
                                <p class="mb-0"><strong>ATHD % is 2.8%.</strong> Here question is if bulb is resistive so why there is Amps THD.</p>
                                <p class="mb-0"><strong>Answer:</strong> ATHD is sum of VTHD and Distortion caused by load. So NET THD is 0.1%.</p>
                                <p class="mb-0">3rd harmonics of Voltage is 6.329 Volts.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Voltage Harmonics in % for 14 Watt Incandescent Bulb by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/14WVrms.webp" alt="Voltage Harmonics in % for 14 Watt Incandescent Bulb by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics of voltage in % of first harmonics. 3rd Voltage harmonics is 2.1% of Vrms Harmonics.</p>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Note:</strong> Here we note that ideally first harmonics is to be equal of Vrms and other order harmonics are to 0.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">3rd Harmonics Value of Current by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/14WVthdPer.webp" alt="3rd Harmonics Value of Current by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics Value of Amps. It is 0.985mA.</p>
                        
                        <h4 class="mt-4">3rd Harmonics % of Current for 14 W Incandescent Bulb by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/14WATHDValue.webp" alt="3rd Harmonics % of current for 14 W Incandescent Bulb by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the above image 3rd Harmonics of Amps shows in display 6. It is 1.6% of Arms (63.77mA).</p>
                        
                        <p>Other parameters can also be seen on SPEA-1.</p>
                        
                        <h4 class="mt-4">SPEA-1 Software for Testing of 14 W Incandescent Bulb</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/14WSoftMain.webp" alt="Software page for testing of 14 W Incandescent Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Software is connected to SPEA-1 for real time data viewing and reporting.</p>
                        
                        <h4 class="mt-4">Harmonics Spectrum Analysis</h4>
                        
                        <h5>Voltage Harmonics Spectrum of 14 W Incandescent Bulb by SPEA-1 Software</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/14WVrms.webp" alt="Voltage Harmonics Spectrum of 14 W Incandescent Bulb by SPEA-1 Software" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the voltage harmonics spectrum. All values are given in % of Vrms.</p>
                        
                        <h5>Current Harmonics Spectrum for 14 W Incandescent Bulb by SPEA-1 Software</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/14WVthdPer.webp" alt="Current Harmonics Spectrum for 14 W Incandescent Bulb by SPEA-1 Software" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the Amps(Current) harmonics spectrum. All values are given in % of Arms.</p>
                        
                        <h4 class="mt-4">Harmonics Report</h4>
                        
                        <p>Harmonics report is also generated which contains the parameter values with Harmonics spectrum.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/harmonics-spectrum-report-14w-incandescent-bulb.pdf" class="btn btn-primary" target="_blank">
                                <i class="fas fa-file-pdf me-2"></i>Download Harmonics Spectrum Report of 14 W Incandescent Bulb
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/15-w-incandescent-bulb/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Test Report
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
                                <a href="img/incandescent-bulb-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Incandescent Bulb Testing Procedure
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