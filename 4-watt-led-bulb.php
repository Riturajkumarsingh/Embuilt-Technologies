<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">4 Watt LED Bulb Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">4 Watt LED Bulb</li>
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
                        <h2 class="mb-4">4 Watt LED Bulb Testing</h2>
                        
                        <p class="lead">We are testing a 4 Watt LED Bulb at 220 Volts UPS AC input. We are using Embuilt SPEA-1 to test the Bulb properties.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Specifications:</h5>
                                <p class="mb-0">4W, 27mA, 220-240 Volts AC, 50Hz</p>
                            </div>
                        </div>
                        
                        <div class="text-center my-4">
                            <img src="img/4WVrms.webp" alt="4 W LED Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <p class="text-muted">LED driver testing, SMPS Testing, 4 Watt LED Bulb, 4 Watt LED Bulb Testing, SPEA-1 Main page for 4 Watt LED Bulb</p>
                        
                        <h4 class="mt-4">Test Results</h4>
                        
                        <p>When power is on the following results are found:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Vrms:</strong> 222.1 Volts</li>
                                    <li class="list-group-item"><strong>Arms:</strong> 23.37mA</li>
                                    <li class="list-group-item"><strong>Watt:</strong> 3.825Watt</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>VTHD%:</strong> 4.0%</li>
                                    <li class="list-group-item"><strong>ATHD%:</strong> 51.2%</li>
                                    <li class="list-group-item"><strong>V3rd Harmonics Value:</strong> 6.329 Volts</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Analysis:</strong> Here we can see that VTHD is 4% which means UPS Supply has 4% distortion in Voltage. It also effect the wave form of UPS Supply or we can say that Voltage waveform is not 100% sine wave (Ideal condition).</p>
                                <p class="mb-0">ATHD % is 51.2 which means LED Driver(Internal in LED Bulb) distorted the AMPS waveform by 51.2 %. It also has effect of Voltage THD.</p>
                                <p class="mb-0">We can also see the 3rd harmonics of Voltage is 6.329 Volts.</p>
                            </div>
                        </div>
                        
                        <div class="text-center my-4">
                            <img src="img/4WVthdPer.webp" alt="SPEA-1 Main page for 4 Watt LED Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <p class="text-muted">LED driver testing, SMPS Testing, 4 Watt LED Bulb, 4 Watt LED Bulb Testing, SPEA-1 Main page for 4 Watt LED Bulb</p>
                        
                        <h4 class="mt-4">Voltage 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/4WAthdPer.webp" alt="Voltage 3rd Harmonics %" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics of voltage in % of first harmonics. 3rd Voltage harmonics is 2.8% of Vrms Harmonics.</p>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Note:</strong> Here we note that ideally first harmonics is to be equal of Vrms and other order harmonics are to 0.</p>
                                <p class="mb-0"><strong>So we need to minimize the harmonics.</strong></p>
                            </div>
                        </div>
                        
                        <div class="text-center my-4">
                            <img src="img/4WLED Bulb.webp" alt="SPEA-1 Main page for 4 Watt LED Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <p class="text-muted">LED driver testing, SMPS Testing, 4 Watt LED Bulb, 4 Watt LED Bulb Testing, SPEA-1 Main page for 4 Watt LED Bulb</p>
                        
                        <h4 class="mt-4">Amps (Current) 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/4WLEDBulbVSpectrum.webp" alt="Amps 3rd Harmonics Value" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics Value of Amps. It is 8.374mA it has another waveform with Amps(Current) level of 8.374mA.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/4WattLEDBulbCurrentSpectrum.webp" alt="Amps 3rd Harmonics Display" class="img-fluid rounded shadow">
                        </div>
                        
                        <p class="text-muted">LED driver testing, SMPS Testing, 4 Watt LED Bulb, 4 Watt LED Bulb Testing, SPEA-1 Main page for 4 Watt LED Bulb</p>
                        
                        <p>In the above image 3rd Harmonics of Amps shows in display 6. It is 35.6% of Arms (23.54mA).</p>
                        
                        <p>Other parameters can also be seen on SPEA-1.</p>
                        
                        <h4 class="mt-4">SPEA-1 Software Integration</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/4WattLEDBulbCurrentSpectrum.webp" alt="SPEA-1 Software for 4 Watt LED Bulb" class="img-fluid rounded shadow">
                        </div>
                        
                        <p class="text-muted">LED driver testing, SMPS Testing, 4 Watt LED Bulb, 4 Watt LED Bulb Testing, SPEA-1 Software for 4 Watt LED Bulb</p>
                        
                        <p>Software is connected to SPEA-1 for real time data viewing and reporting.</p>
                        
                        <h4 class="mt-4">Harmonics Spectrum Analysis</h4>
                        
                        <h5>4 Watt LED Bulb Voltage Harmonics Spectrum</h5>
                        
                        
                        
                        <p>Above is the voltage harmonics spectrum of 4 Watt LED Bulb. All values are given in % of Vrms.</p>
                        
                        <h5>4 Watt LED Bulb Amps (Current) Harmonics Spectrum</h5>
                        
                        
                            <img src="img/4WLEDBulbVSpectrum.webp" alt="Current Harmonics Spectrum" class="img-fluid rounded shadow">
                        
                        <h4 class="mt-4">Harmonics Report</h4>
                        
                        <p>Harmonics report is also generated for 4W led bulb which contains the parameter values with Harmonics spectrum.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/harmonics-spectrum-report-4w-led-bulb.pdf" class="btn btn-primary" target="_blank">
                                <i class="fas fa-file-pdf me-2"></i>Download Harmonics Spectrum Report of 4 W Led Bulb
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/4-watt-led-bulb/" 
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
                                <a href="img/spea-1-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>SPEA-1 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/led-bulb-harmonics-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>LED Bulb Harmonics Testing Procedure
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