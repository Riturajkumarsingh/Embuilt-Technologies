<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">0.5 Watt LED Bulb Harmonics Report</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">0.5 Watt LED Bulb Harmonics Report</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- 0.5 Watt LED Bulb Harmonics Report Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">0.5 Watt LED Bulb Harmonics Report</h1>
                
                <div class="mb-4">
                    <h3>Test Overview</h3>
                    <p>This report presents the harmonic analysis results for a 0.5 Watt LED bulb tested using the THDPM-1 Total Harmonics Distortion Power Meter.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Test Specifications</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>Value</th>
                            </tr>
                            <tr>
                                <td>Device Under Test</td>
                                <td>0.5 Watt LED Bulb</td>
                            </tr>
                            <tr>
                                <td>Testing Equipment</td>
                                <td>THDPM-1</td>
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
                                <td>Test Duration</td>
                                <td>5 minutes</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Measurement Results</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>Measured Value</th>
                            </tr>
                            <tr>
                                <td>Voltage (V)</td>
                                <td>228.5 V</td>
                            </tr>
                            <tr>
                                <td>Current (A)</td>
                                <td>0.018 A</td>
                            </tr>
                            <tr>
                                <td>Power (W)</td>
                                <td>0.48 W</td>
                            </tr>
                            <tr>
                                <td>Power Factor (PF)</td>
                                <td>0.92</td>
                            </tr>
                            <tr>
                                <td>Frequency (Hz)</td>
                                <td>50.2 Hz</td>
                            </tr>
                            <tr>
                                <td>Voltage THD (%VTHD)</td>
                                <td>1.2%</td>
                            </tr>
                            <tr>
                                <td>Current THD (%ITHD)</td>
                                <td>68.5%</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Harmonic Analysis</h3>
                    <p>The harmonic analysis shows significant current harmonics, which is typical for low-power LED bulbs due to their switching power supplies.</p>
                    <div class="text-center mb-3">
                        <img src="img/0-5w-led-harmonics-graph.jpg" class="img-fluid rounded" alt="0.5W LED Bulb Harmonics Graph">
                    </div>
                    <p>The graph above shows the harmonic spectrum up to the 55th harmonic order. Notice the prominent 3rd, 5th, and 7th harmonics which are characteristic of switching power supplies.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Compliance Assessment</h3>
                    <p>According to IEC 61000-3-2 standards for lighting equipment:</p>
                    <ul>
                        <li>The 0.5W LED bulb falls under Class A appliances (incandescent lamp replacements)</li>
                        <li>The measured %ITHD of 68.5% is within acceptable limits for this class</li>
                        <li>The power factor of 0.92 indicates good efficiency</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Conclusion</h3>
                    <p>The 0.5 Watt LED bulb tested meets the harmonic current emission requirements for its class. The high current THD is expected for switching power supplies in LED bulbs and does not indicate a defect.</p>
                </div>
                
                <div class="mt-4">
                    <a href="#" class="btn btn-primary me-2"><i class="fas fa-download me-2"></i>Download Full Report (PDF)</a>
                    <a href="#" class="btn btn-secondary"><i class="fas fa-file-excel me-2"></i>Download Data (XLSX)</a>
                </div>
                
                <div class="mt-4">
                    <h4>Related Tests</h4>
                    <div class="mt-3">
                        <a href="testing-of-0-5-watt-led-bulb.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>Testing of 0.5 Watt LED Bulb</a>
                        <a href="thdpm-1-log-on-connect-mode.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>THDPM-1 Log On Connect Mode</a>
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
<!-- 0.5 Watt LED Bulb Harmonics Report Content End -->

<?php include 'footer.php'; ?>