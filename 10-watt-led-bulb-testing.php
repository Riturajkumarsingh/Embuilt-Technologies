<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">10 Watt LED Bulb Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">10 Watt LED Bulb</li>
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
                        <h2 class="mb-4">10 Watt LED Bulb Testing</h2>
                        
                        <p class="lead">We are going to test a 10 Watt LED Bulb using PT-AC (Production Tester- AC)</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">LED Bulb Specification:</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Voltage:</strong> 220V to 240V</li>
                                    <li class="list-group-item"><strong>Current:</strong> 55 mAmp (0.055 Amp)</li>
                                    <li class="list-group-item"><strong>Frequency:</strong> 50/60 Hz</li>
                                    <li class="list-group-item"><strong>Power Factor:</strong> >0.9</li>
                                    <li class="list-group-item"><strong>Wattage:</strong> 10W</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Set Tolerance in PT-AC:</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Current:</strong> 0 Amp to 2 Amp</li>
                                    <li class="list-group-item"><strong>Power Factor:</strong> 0 to 1</li>
                                    <li class="list-group-item"><strong>Wattage:</strong> 7W to 12W</li>
                                </ul>
                            </div>
                        </div>
                        
                        <p>Above specification is set in PT-AC meter in two ways- By PT-AC software OR Manually.</p>
                        
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Setting Methods:</h5>
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item">Set testing tolerance in the PT-AC Software with name 10 Watt bulb on index 01</li>
                                    <li class="list-group-item">Set testing tolerance in the PT-AC meter Manually<br>
                                    This video contains the whole process of setting testing tolerance in the PT-AC meter and testing of loads.</li>
                                </ol>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Connection Diagram</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/page.webp" alt="Connection diagram of AC Power Source and Testing 10 Watt Load with PT-AC meter" class="img-fluid rounded shadow">
                            <p class="mt-2"><em>Connection diagram of AC Power Source and Testing 10 Watt Load with PT-AC meter</em></p>
                        </div>
                        
                        <h4 class="mt-4">Readings of PT-AC for the Testing of 10 Watt LED Bulb</h4>
                        
                        <p>PT-AC device shows Input Voltage on first screen from left side is 245.1 Volt</p>
                        
                        <h5 class="mt-4">Comparison of LED Bulb Specification and Set Tolerance in the PT-AC Device</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Parameters</th>
                                        <th>Bulb Specification</th>
                                        <th>Set Tolerance</th>
                                        <th>PT-AC Values</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Current</td>
                                        <td>0.055 Amp</td>
                                        <td>0 Amp – 2 Amp</td>
                                        <td>0.036 Amp</td>
                                        <td class="text-success"><strong>Pass</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Power Factor</td>
                                        <td>>0.9</td>
                                        <td>0 – 1</td>
                                        <td>0.9667</td>
                                        <td class="text-success"><strong>Pass</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Wattage</td>
                                        <td>10 W</td>
                                        <td>7 W – 12 W</td>
                                        <td>8.740 W</td>
                                        <td class="text-success"><strong>Pass</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="alert alert-success mt-4">
                            <h5 class="alert-heading">Test Result</h5>
                            <p>From the above result, All the parameters PASS according to set tolerance. So this LED Bulb is OK.</p>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/10watt-testing/" 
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
                                <a href="production-tester-ac.php">PT-AC Production Tester</a>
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
                                <a href="testing-of-0-5-watt-led-bulb.php">Testing of 0.5 Watt LED Bulb</a>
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
                                <a href="img/pt-ac-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>PT-AC User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/led-bulb-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>LED Bulb Testing Procedure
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