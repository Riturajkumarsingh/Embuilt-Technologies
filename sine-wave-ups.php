<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Sine Wave UPS Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Sine Wave UPS</li>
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
                        <h2 class="mb-4">Sine Wave UPS Testing</h2>
                        
                        <p class="lead">Today demand of pure sine wave inverter/UPS is increasing because square wave UPS/Inverter can not run various equipments. So we have taken a sine wave UPS for testing.</p>
                        
                        <p>We can know the purity of sine wave inverter by harmonics analysis. A square wave inverter has very high voltage THD at output whereas pure sine wave has zero THD (Ideal).</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">UPS Harmonic Test Report</h5>
                                <p><strong>Date:</strong> 11-11-2014</p>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Standard</h6>
                                        <p>UL1778 article 49 Harmonic Distortion Test</p>
                                        
                                        <h6>Instrument Under Test</h6>
                                        <p>UPS 600VA</p>
                                        
                                        <h6>Company Name</h6>
                                        <p>Sukm</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Rated Voltage and Load</h6>
                                        <p>12V, 50A</p>
                                        
                                        <h6>Battery Type</h6>
                                        <p>Tubular Battery</p>
                                        
                                        <h6>Test Condition</h6>
                                        <p>On battery source (Assuming full charge battery)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Load Pattern</h4>
                        
                        <h5>On 10% Load</h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Load Condition</th>
                                        <th>Voltage</th>
                                        <th>Voltage Harmonics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>55.38 VA</td>
                                        <td>227 V</td>
                                        <td>2.843%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h6>Voltage Harmonics Spectrum of UPS on 10% Load by SPEA-1</h6>
                        
                        <div class="text-center my-4">
                            <img src="img/55VA.webp" alt="Voltage Harmonics Spectrum of UPS on 10% Load by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h6>Comments:</h6>
                                <ul class="mb-0">
                                    <li>Vthd is 2.843%.</li>
                                    <li>Fundamental harmonics is 99.9 % of Vrms which is good.</li>
                                    <li>Third harmonics is 2.2%</li>
                                    <li>From 5th to 13th harmonics are less than 1% of Vrms.</li>
                                    <li>Other harmonics are zero.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5>On 20% Load</h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Load Condition(VA)</th>
                                        <th>Voltage</th>
                                        <th>Voltage Harmonics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>124.78</td>
                                        <td>227.3</td>
                                        <td>2.611</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h6>Voltage Harmonics Spectrum of UPS on 20% Load by SPEA-1</h6>
                        
                        <div class="text-center my-4">
                            <img src="img/124VA.webp" alt="Voltage Harmonics Spectrum of UPS on 20% Load by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h6>Comment:</h6>
                                <ul class="mb-0">
                                    <li>Vthd is 2.611%</li>
                                    <li>First harmonics remain same on 99.9%.</li>
                                    <li>Third harmonic is also same on 2.2%.</li>
                                    <li>15 to 25 harmonics are slightly increases.</li>
                                    <li>Others are zero.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5>On 25% Load</h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Load Condition(VA)</th>
                                        <th>Voltage</th>
                                        <th>Voltage Harmonics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>153.9</td>
                                        <td>226.3</td>
                                        <td>2.755</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h6>Voltage Harmonics Report for UPS on 25% Load generated by SPEA-1</h6>
                        
                        <div class="text-center my-4">
                            <img src="img/153VA.webp" alt="Voltage Harmonics Report for UPS on 25% Load generated by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h6>Comment:</h6>
                                <ul class="mb-0">
                                    <li>Vthd is 2.755%.</li>
                                    <li>Fundamental harmonic is remain same.</li>
                                    <li>Third harmonic increased by 0.1%.</li>
                                    <li>Others are same as previous.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5>On 40% Load</h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Load Condition(VA)</th>
                                        <th>Voltage</th>
                                        <th>Voltage Harmonics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>194.53</td>
                                        <td>223.6</td>
                                        <td>2.835</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h6>Voltage Harmonics Report of UPS on 40% Load generated by SPEA-1</h6>
                        
                        <div class="text-center my-4">
                            <img src="img/194VA.webp" alt="Voltage Harmonics Report of UPS on 40% Load generated by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h6>Comment:</h6>
                                <ul class="mb-0">
                                    <li>Vthd is 2.835%.</li>
                                    <li>Third harmonic is again increased by 0.1%.</li>
                                    <li>5th to 17th harmonics are slightly increased.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5>On 50% Load</h5>
                        
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Load Condition(VA)</th>
                                        <th>Voltage</th>
                                        <th>Voltage Harmonics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>302.8</td>
                                        <td>222.8</td>
                                        <td>3.596</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h6>Voltage Harmonics Report of UPS on 50% Load generated by SPEA-1</h6>
                        
                        <div class="text-center my-4">
                            <img src="img/302VA.webp" alt="Voltage Harmonics Report of UPS on 50% Load generated by SPEA-1" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h6>Comment:</h6>
                                <ul class="mb-0">
                                    <li>Vthd is 3.596%</li>
                                    <li>Third harmonic is also increased by 0.7 %.</li>
                                    <li>Harmonics from 5th to 15 are also increased.</li>
                                    <li>Others are zero.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Summary</h4>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li>UPS showing overload on load over 300VA.</li>
                                    <li>As load increases THD increases.</li>
                                    <li>At load above 50% THD is greater than 3.</li>
                                    <li>3rd harmonic is affected most (0.9% change).</li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5>Testing Instrument – SPEA-1</h5>
                        <p><strong>Test Done By –</strong> Himanshu Sharma (Electronic Testing)</p>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/sine-wave-ups/" 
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
                            <li class="list-group-item">
                                <a href="laptop-adapter.php">Testing of Laptop Adapter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="square-wave-ups.php">Testing of Square Wave UPS</a>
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
                                <a href="img/ups-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>UPS Testing Procedure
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