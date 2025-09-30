<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Laptop Adapter Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Laptop Adapter</li>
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
                        <h2 class="mb-4">Laptop Adapter Testing</h2>
                        
                        <p class="lead">WE ARE TESTING A LAPTOP ADAPTER AT 220 VOLTS UPS AC INPUT. WE ARE USING EMBUILT SPEA-1 TO TEST THE ADAPTER PROPERTIES.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Laptop Adapter Specifications:</h5>
                                <p class="mb-0">100-240 Volts AC, 1.6A, 50-60Hz</p>
                            </div>
                        </div>
                        
                        <div class="text-center my-4">
                            <img src="img/laptop with charger.webp" alt="Laptop Adapter Specifications" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Testing of Laptop Adapter using SPEA-1 (Main Page)</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/LAPTOP CHARGER.webp" alt="Testing of Laptop Adapter using SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Test Results</h4>
                        
                        <p>When power is on the following results are found:</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Vrms:</strong> 217.8 Volts</li>
                                    <li class="list-group-item"><strong>Arms:</strong> 376.6mA</li>
                                    <li class="list-group-item"><strong>Watt:</strong> 59.36Watt</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>VTHD%:</strong> 8.7%</li>
                                    <li class="list-group-item"><strong>ATHD%:</strong> 82.6%</li>
                                    <li class="list-group-item"><strong>V3rd Harmonics Value:</strong> 15.67 Volts</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Analysis:</strong> Here we can see that VTHD is 8.7% which means UPS Supply has 8.7% distortion in Voltage. It also effect the wave form of UPS Supply or we can say that Voltage waveform is not 100% sine wave (Ideal condition).</p>
                                <p class="mb-0">ATHD % is 82.6 which means Laptop Adapter distorted the AMPS waveform by 82.6 %. It also has effect of Voltage THD.</p>
                                <p class="mb-0">We can also see the 3rd harmonics of Voltage is 15.67 Volts.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Voltage 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/LaptopVrms.webp" alt="Voltage 3rd Harmonics analysis page of SPEA-1 for Laptop Charger" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics of voltage in % of first harmonics. 3rd Voltage harmonics is 7.1% of Vrms Harmonics.</p>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Note:</strong> Here we note that ideally first harmonics is to be equal of Vrms and other order harmonics are to 0.</p>
                                <p class="mb-0"><strong>So we need to minimize the harmonics.</strong></p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Amps (Current) 3rd Harmonics Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/LaptopVTHDPer.webp" alt="Amps 3rd harmonics value" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Here we can see the 3rd harmonics Value of Amps. It is 215.01mA it has another waveform with Amps(Current) level of 215.01mA.</p>
                        
                        <h4 class="mt-4">AMPS (Current) 3rd Harmonics Display of SPEA-1 for Laptop Charger</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/laptopAdapterASpectrum.webp" alt="AMPS (Current) 3rd harmonics display of SPEA-1 for Laptop Charger" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the above image 3rd Harmonics of Amps shows in display 6. It is 57.1% of Arms (378.1mA).</p>
                        
                        <p>Other parameters can also be seen on SPEA-1.</p>
                        
                        <h4 class="mt-4">SPEA-1 Software for Analysis and Testing of Laptop Charger (Laptop Adapter)</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/LaptopVTHDPer.webp" alt="SPEA-1 Software for analysis and Testing of Laptop Charger(Laptop Adapter)" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Software is connected to SPEA-1 for real time data viewing and reporting.</p>
                        
                        <h4 class="mt-4">Harmonics Spectrum Analysis</h4>
                        
                        <h5>Voltage Harmonics Spectrum by SPEA-1 Software for Laptop Adapter (Charger)</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/LaptopVTHDPer.webp" alt="Voltage Harmonics Spectrum by SPEA-1 Software for Laptop Adapter(Charger)" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the voltage harmonics spectrum. All values are given in % of Vrms.</p>
                        
                        <h5>AMPS (Current) Harmonics Analysis by SPEA-1 Software for Laptop Adapter</h5>
                        
                        <div class="text-center my-4">
                            <img src="img/LaptopVTHDPer.webp" alt="AMPS(Current) Harmonics Analysis by SPEA-1 Software for Laptop Adapter" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above is the Amps(Current) harmonics spectrum. All values are given in % of Arms.</p>
                        
                        <h4 class="mt-4">Harmonics Report</h4>
                        
                        <p>Harmonics report is also generated which contains the parameter values with Harmonics spectrum.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/harmonics-report-laptop-adapter.pdf" class="btn btn-primary" target="_blank">
                                <i class="fas fa-file-pdf me-2"></i>Download Harmonics Report generated by SPEA-1 Software for Laptop Adapter
                            </a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/laptop-adapter/" 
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
                            <li class="list-group-item">
                                <a href="tubelight.php">Testing of Tube Light</a>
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
                                <a href="img/laptop-adapter-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Laptop Adapter Testing Procedure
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