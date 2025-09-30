<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">THDPM-1 Test Report</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">THDPM-1 Test Report</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- THDPM-1 Test Report Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">THDPM-1 Test Report</h1>
                
                <div class="mb-4">
                    <h3>Report Summary</h3>
                    <p>This report presents the comprehensive test results obtained using the THDPM-1 Total Harmonics Distortion Power Meter. The device was tested under various conditions to evaluate its performance and accuracy.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Test Equipment</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Equipment</th>
                                <th>Model</th>
                                <th>Serial No.</th>
                            </tr>
                            <tr>
                                <td>Primary Test Device</td>
                                <td>THDPM-1</td>
                                <td>THDPM-1-2023-001</td>
                            </tr>
                            <tr>
                                <td>Reference Standard</td>
                                <td>Fluke 435 Power Analyzer</td>
                                <td>FLK-435-2023-001</td>
                            </tr>
                            <tr>
                                <td>Load Bank</td>
                                <td>Chroma 63800</td>
                                <td>CH-63800-2023-001</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Test Conditions</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>Value</th>
                                <th>Tolerance</th>
                            </tr>
                            <tr>
                                <td>Ambient Temperature</td>
                                <td>25°C</td>
                                <td>±2°C</td>
                            </tr>
                            <tr>
                                <td>Relative Humidity</td>
                                <td>50%</td>
                                <td>±10%</td>
                            </tr>
                            <tr>
                                <td>Input Voltage</td>
                                <td>230V AC</td>
                                <td>±1%</td>
                            </tr>
                            <tr>
                                <td>Frequency</td>
                                <td>50Hz</td>
                                <td>±0.1Hz</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Accuracy Test Results</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>THDPM-1 Reading</th>
                                <th>Reference Reading</th>
                                <th>Error (%)</th>
                                <th>Specification</th>
                            </tr>
                            <tr>
                                <td>Voltage (V)</td>
                                <td>229.8</td>
                                <td>230.1</td>
                                <td>0.13</td>
                                <td>±0.5%</td>
                            </tr>
                            <tr>
                                <td>Current (A)</td>
                                <td>1.52</td>
                                <td>1.53</td>
                                <td>0.65</td>
                                <td>±1.0%</td>
                            </tr>
                            <tr>
                                <td>Power (W)</td>
                                <td>325.4</td>
                                <td>327.8</td>
                                <td>0.73</td>
                                <td>±1.5%</td>
                            </tr>
                            <tr>
                                <td>Power Factor</td>
                                <td>0.932</td>
                                <td>0.935</td>
                                <td>0.32</td>
                                <td>±1.0%</td>
                            </tr>
                            <tr>
                                <td>Frequency (Hz)</td>
                                <td>50.02</td>
                                <td>50.00</td>
                                <td>0.04</td>
                                <td>±0.1%</td>
                            </tr>
                            <tr>
                                <td>Voltage THD (%)</td>
                                <td>1.8</td>
                                <td>1.9</td>
                                <td>5.3</td>
                                <td>±10%</td>
                            </tr>
                            <tr>
                                <td>Current THD (%)</td>
                                <td>12.4</td>
                                <td>12.8</td>
                                <td>3.1</td>
                                <td>±10%</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Harmonics Measurement Test</h3>
                    <p>The THDPM-1 was tested for its ability to measure harmonics up to the 55th order. Results were compared with the reference Fluke 435 Power Analyzer.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Harmonic Order</th>
                                <th>THDPM-1 (%)</th>
                                <th>Reference (%)</th>
                                <th>Error (%)</th>
                            </tr>
                            <tr>
                                <td>3rd</td>
                                <td>5.2</td>
                                <td>5.4</td>
                                <td>3.7</td>
                            </tr>
                            <tr>
                                <td>5th</td>
                                <td>3.8</td>
                                <td>4.0</td>
                                <td>5.0</td>
                            </tr>
                            <tr>
                                <td>7th</td>
                                <td>2.1</td>
                                <td>2.2</td>
                                <td>4.5</td>
                            </tr>
                            <tr>
                                <td>9th</td>
                                <td>1.5</td>
                                <td>1.6</td>
                                <td>6.3</td>
                            </tr>
                            <tr>
                                <td>11th</td>
                                <td>0.9</td>
                                <td>1.0</td>
                                <td>10.0</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Functional Tests</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Function</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                            <tr>
                                <td>Basic Measurements</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>All parameters within specification</td>
                            </tr>
                            <tr>
                                <td>Harmonics Analysis</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>Accurate up to 55th harmonic</td>
                            </tr>
                            <tr>
                                <td>Data Logging</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>Pen drive interface working correctly</td>
                            </tr>
                            <tr>
                                <td>Log On Connect</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>Automatic logging feature functional</td>
                            </tr>
                            <tr>
                                <td>Display</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>Graphic LCD clear and readable</td>
                            </tr>
                            <tr>
                                <td>Software Interface</td>
                                <td><span class="badge bg-success">PASS</span></td>
                                <td>Real-time data viewing operational</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Conclusion</h3>
                    <p>The THDPM-1 Total Harmonics Distortion Power Meter has successfully passed all accuracy and functional tests. The device meets all specified performance criteria and is suitable for its intended applications in power quality analysis and harmonic measurement.</p>
                    <p>All measured parameters are within the specified accuracy limits. The harmonics measurement capability up to the 55th order is functioning correctly with acceptable accuracy.</p>
                </div>
                
                <div class="mt-4">
                    <a href="#" class="btn btn-primary me-2"><i class="fas fa-download me-2"></i>Download Full Report (PDF)</a>
                    <a href="#" class="btn btn-secondary"><i class="fas fa-file-excel me-2"></i>Download Test Data (XLSX)</a>
                </div>
                
                <div class="mt-4">
                    <h4>Related Documents</h4>
                    <div class="mt-3">
                        <a href="thdpm-1-log-on-connect-mode.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>THDPM-1 Log On Connect Mode</a>
                        <a href="0-5-watt-led-bulb-harmonics-report.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>0.5 Watt LED Bulb Harmonics Report</a>
                        <a href="fan-regulator-connection-harmonic-testing.php" class="d-block text-decoration-none"><i class="fas fa-link me-2"></i>Fan Regulator Connection & Harmonic Testing</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">Test Report Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> Calibration Certificate</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> Test Procedure Document</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> Test Process Video</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> Equipment Specifications</a></li>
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
<!-- THDPM-1 Test Report Content End -->

<?php include 'footer.php'; ?>