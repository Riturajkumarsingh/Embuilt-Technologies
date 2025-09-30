<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Fan Regulator Connection & Harmonic Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Fan Regulator Connection & Harmonic Testing</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Fan Regulator Connection & Harmonic Testing Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">Fan Regulator Connection & Harmonic Testing</h1>
                
                <div class="mb-4">
                    <h3>Introduction</h3>
                    <p>Fan regulators are commonly used to control the speed of ceiling fans. This test examines the connection methods and harmonic characteristics of a typical fan regulator when used with a ceiling fan.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Test Setup</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <img src="img/fan-regulator-setup.jpg" class="card-img-top" alt="Fan Regulator Test Setup">
                                <div class="card-body">
                                    <p class="card-text">Test setup showing fan regulator connection to THDPM-1</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <img src="img/fan-regulator-wiring.jpg" class="card-img-top" alt="Fan Regulator Wiring">
                                <div class="card-body">
                                    <p class="card-text">Wiring diagram for fan regulator connection</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Connection Method</h3>
                    <p>The fan regulator is connected in series with the fan motor. The regulator controls the voltage supplied to the motor by varying the phase angle of the AC waveform.</p>
                    <ol>
                        <li>Connect the input terminals of the regulator to the AC power source</li>
                        <li>Connect the output terminals of the regulator to the fan motor</li>
                        <li>Ensure proper grounding of the regulator and fan</li>
                        <li>Connect the THDPM-1 in parallel to measure voltage and current</li>
                    </ol>
                </div>
                
                <div class="mb-4">
                    <h3>Test Parameters</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>Value</th>
                            </tr>
                            <tr>
                                <td>Input Voltage</td>
                                <td>230V AC</td>
                            </tr>
                            <tr>
                                <td>Frequency</td>
                                <td>50Hz</td>
                            </tr>
                            <tr>
                                <td>Fan Type</td>
                                <td>45W Ceiling Fan</td>
                            </tr>
                            <tr>
                                <td>Regulator Type</td>
                                <td>Triac-based Phase Control</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Harmonic Analysis Results</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Speed Setting</th>
                                <th>Voltage (V)</th>
                                <th>Current (A)</th>
                                <th>Power (W)</th>
                                <th>PF</th>
                                <th>%VTHD</th>
                                <th>%ITHD</th>
                            </tr>
                            <tr>
                                <td>High (100%)</td>
                                <td>228.5</td>
                                <td>0.32</td>
                                <td>68.5</td>
                                <td>0.93</td>
                                <td>1.5%</td>
                                <td>12.8%</td>
                            </tr>
                            <tr>
                                <td>Medium (75%)</td>
                                <td>195.2</td>
                                <td>0.28</td>
                                <td>49.2</td>
                                <td>0.89</td>
                                <td>8.2%</td>
                                <td>35.6%</td>
                            </tr>
                            <tr>
                                <td>Low (50%)</td>
                                <td>152.7</td>
                                <td>0.24</td>
                                <td>32.1</td>
                                <td>0.87</td>
                                <td>15.4%</td>
                                <td>58.3%</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Harmonic Spectrum</h3>
                    <div class="text-center mb-3">
                        <img src="img/fan-regulator-harmonics.jpg" class="img-fluid rounded" alt="Fan Regulator Harmonics Spectrum">
                    </div>
                    <p>The harmonic spectrum shows increasing THD as the speed setting is reduced. The triac-based phase control introduces significant current harmonics, particularly at lower speeds.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Observations</h3>
                    <ul>
                        <li>Voltage THD increases with lower speed settings due to phase control</li>
                        <li>Current THD is significantly higher than voltage THD at all settings</li>
                        <li>Power factor decreases as speed is reduced</li>
                        <li>The 3rd, 5th, and 7th harmonics are most prominent</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Recommendations</h3>
                    <ul>
                        <li>For sensitive electronic equipment, consider using electronic fan controllers instead of triac-based regulators</li>
                        <li>Install harmonic filters if high THD levels are problematic</li>
                        <li>Regular maintenance of fan regulators can help maintain performance</li>
                    </ul>
                </div>
                
                <div class="mt-4">
                    <a href="#" class="btn btn-primary me-2"><i class="fas fa-download me-2"></i>Download Test Report (PDF)</a>
                    <a href="#" class="btn btn-secondary"><i class="fas fa-file-excel me-2"></i>Download Data (XLSX)</a>
                </div>
                
                <div class="mt-4">
                    <h4>Related Tests</h4>
                    <div class="mt-3">
                        <a href="testing-of-0-5-watt-led-bulb.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>Testing of 0.5 Watt LED Bulb</a>
                        <a href="0-5-watt-led-bulb-harmonics-report.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>0.5 Watt LED Bulb Harmonics Report</a>
                        <a href="test-report.php" class="d-block text-decoration-none"><i class="fas fa-link me-2"></i>THDPM-1 Test Report</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">Testing Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> Testing Standards Document</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> Equipment Calibration Certificate</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> Testing Procedure Video</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> Test Setup Diagram</a></li>
                    </ul>
                </div>
                
                <div class="bg-light p-4 rounded mt-4">
                    <h4 class="mb-4">Related Products</h4>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/thdpm meter(1).webp" class="img-fluid rounded" style="width: 80px;" alt="THDPM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">THDPM-1</h6>
                            <p class="mb-0">Total Harmonics Distortion Power Meter</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/product1.png" class="img-fluid rounded" style="width: 80px;" alt="DTM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">DTM-1</h6>
                            <p class="mb-0">Digital Tester for LED Drivers</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <img src="img/product3.jpg" class="img-fluid rounded" style="width: 80px;" alt="DPA-1i">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">DPA-1i</h6>
                            <p class="mb-0">Digital Power Analyzer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fan Regulator Connection & Harmonic Testing Content End -->

<?php include 'footer.php'; ?>