<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Tube Light Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Tube Light</li>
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
                        <h2 class="mb-4">Tube Light Testing</h2>
                        
                        <p class="lead">We are testing a Tubelight at 220 Volts UPS AC input. We are using Embuilt SPEA-1 to test the Bulb properties.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">LED Driver Testing with THD Measurement</h5>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Test Results</h4>
                        
                        <p>When power is on the following results are found:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Vrms:</strong> 222.4 Volts</li>
                                    <li class="list-group-item"><strong>Arms:</strong> 153.4mA</li>
                                    <li class="list-group-item"><strong>Watt:</strong> 32.24Watt</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>VTHD%:</strong> 4.3%</li>
                                    <li class="list-group-item"><strong>ATHD%:</strong> 28.8%</li>
                                    <li class="list-group-item"><strong>V3rd Harmonics Value:</strong> 6.891Volts</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Analysis:</strong> Here we can see that VTHD is 4% which means UPS Supply has 4.3% distortion in Voltage. It also effect the wave form of UPS Supply or we can say that Voltage waveform is not 100% sine wave (Ideal condition).</p>
                                <p class="mb-0">ATHD % is 28.8% which means LED Driver(Internal in LED Bulb) distorted the AMPS waveform by 28.8 %. It also has effect of Voltage THD.</p>
                                <p class="mb-0">We can see the 3rd harmonics of Voltage is 6.891 Volts.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Voltage 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/TubelightVrms.webp" alt="Voltage 3rd Harmonics" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics of voltage in % of first harmonics. 3rd Voltage harmonics is 2.8% of Vrms Harmonics.</p>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Note:</strong> Here we note that ideally first harmonics is to be equal of Vrms and other order harmonics are to 0. So we need to minimize the harmonics.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Amps (Current) 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/TubelightVthdValue.webp" alt="Amps 3rd Harmonics Value" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics Value of Amps. It is 30.25mA. Other harmonics can be seen using UP/DOWN Buttons.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/TubelightAthdPer.webp" alt="Amps 3rd Harmonics Display" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the above image 3rd Harmonics of Amps shows in display 6. It is 19.7% of Arms (152.9mA).</p>
                        
                        <p>Other parameters can also be seen on SPEA-1.</p>
                        
                        <h4 class="mt-4">SPEA-1 Software Integration</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/TubeLight.webp" alt="SPEA-1 Software for Tubelight" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Software is connected to SPEA-1 for real time data viewing and reporting.</p>
                        
                        <h4 class="mt-4">Harmonics Spectrum Analysis</h4>
                        
                        <h5>Voltage Harmonics Spectrum</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/TubelightVrms.webp" alt="Voltage Harmonics Spectrum" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the voltage harmonics spectrum. All values are given in % of Vrms.</p>
                        
                        <h5>Current Harmonics Spectrum</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/TubelightVthdValue.webp" alt="Current Harmonics Spectrum" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the Amps(Current) harmonics spectrum. All values are given in % of Arms.</p>
                        
                        <h4 class="mt-4">Harmonics Report</h4>
                        
                        <p>Harmonics report is also generated which contains the parameter values with Harmonics spectrum.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/harmonics-spectrum-report-tubelight.pdf" class="btn btn-primary" target="_blank">
                                <i class="fas fa-file-pdf me-2"></i>Download Harmonics Report
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/tubelight/" 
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
                                <a href="img/tubelight-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Tube Light Testing Procedure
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