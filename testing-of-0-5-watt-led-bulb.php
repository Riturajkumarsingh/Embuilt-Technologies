<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Testing of 0.5 Watt LED Bulb</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">0.5 Watt LED Bulb</li>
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
                        <h2 class="mb-4">Testing of 0.5 Watt LED Bulb</h2>
                        
                        <p class="lead">We are testing a 0.5 Watt LED Bulb at 220 Volts UPS AC input. We are using Embuilt SPEA-1 to test the Bulb properties.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Specifications:</h5>
                                <p class="mb-0">230 Volts AC, 50 Hz, 0.5 W</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Voltage 3rd Harmonic Value of 0.5 Watt LED Bulb by SPEA-1</h4>
                        
                        <p>When power is on the following results are found:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Vrms:</strong> 223.0 Volts</li>
                                    <li class="list-group-item"><strong>Arms:</strong> 18.53mA</li>
                                    <li class="list-group-item"><strong>Watt:</strong> 0.332Watt</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>VTHD%:</strong> 1.4%</li>
                                    <li class="list-group-item"><strong>ATHD%:</strong> 19.7%</li>
                                    <li class="list-group-item"><strong>V3rd Harmonics Value:</strong> 0.577 Volts</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Analysis:</strong> Here we can see that VTHD is 1.4% Supply has small 1.4% distortion in Voltage.</p>
                                <p class="mb-0">ATHD % is 19.4 which means LED Driver(Internal in LED Bulb) distorted the AMPS waveform by 19.4%. It also has effect of Voltage THD.</p>
                                <p class="mb-0">We can also see the 3rd harmonics of Voltage is 0.533Volts.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Voltage 3rd Harmonics % of 0.5 Watt LED Bulb by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/SPEA_1_VoltageHarmonicsPage.webp" alt="Voltage 3rd Harmonics" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics of voltage in % of first harmonics. 3rd Voltage harmonics is 0.336% of Vrms Harmonics.</p>
                        
                        <h4 class="mt-4">Amps (Current) 3rd Harmonics Value of 0.5 Watt LED Bulb by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/R&DVoltageHarmonicsValuePage.webp" alt="Amps 3rd Harmonics Value" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics Value of Amps. It is 1.630mA it has another waveform with Amps(Current) level of 1.630mA.</p>
                        
                        <h4 class="mt-4">AMPS(Current) 3rd Harmonics % of 0.5 Watt LED Bulb</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/R&DAmpsHarmonicsValuePage.webp" alt="Amps 3rd Harmonics %" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the above image 3rd Harmonics of Amps shows in display 6. It is 8.6% of Arms (18.45mA).</p>
                        
                        <p>Other parameters can also be seen on SPEA-1.</p>
                        
                        <p>You can also view readings on the SPEA-1 Software.</p>
                        
                        <h4 class="mt-4">Voltage Spectrum of 0.5 W LED Bulb generated by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/HalfWattLEDBulbVoltageSpectrum.webp" alt="Voltage Spectrum" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the voltage harmonics spectrum of 0.5 Watt LED Bulb. All values are given in % of Vrms.</p>
                        
                        <h4 class="mt-4">Current Harmonics Spectrum of 0.5 Watt LED Bulb generated by SPEA-1</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/HalfWattLEDBulbCurrentSpectrum.webp" alt="Current Harmonics Spectrum" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the Amps(Current) harmonics spectrum of 0.5 Watt LED bulb. All values are given in % of Arms.</p>
                        
                        <h4 class="mt-4">Harmonics Report</h4>
                        
                        <p>Harmonics report is also generated for 0.5 Watt Led bulb which contains the parameter values with Harmonics spectrum.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/harmonics-spectrum-report-0-5w-led-bulb.pdf" class="btn btn-primary" target="_blank">
                                <i class="fas fa-file-pdf me-2"></i>Download Harmonics Spectrum Report of 0.5 Watt LED Bulb
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/testing-of-0-5-watt-led-bulb/" 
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