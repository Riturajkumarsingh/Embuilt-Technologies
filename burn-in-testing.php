<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Burn In Testing</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Burn In Testing</li>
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
                        <h2 class="mb-4">Burn In Testing</h2>
                        
                        <p class="lead">Burn In testing is used to detect the early failure in the semiconductor devices. This test is done over the different electrical voltages for a long time period (usually over 48 to 160 hours). Usually this test is applied as they made to find the early defects caused by faults in manufacturing practice.</p>
                        
                        <h4 class="mt-4">Set-Up</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Measuring Instrument</h5>
                                <p>User can use PRPT-16 manufactured by Embuilt Technologies. It has 16 Channels to monitor loads. User can connects the 16 loads and it shows the pass/fail indication for each load. LCD screen shows the voltages and current and alarm limits can be set easily.</p>
                            </div>
                        </div>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Additional Equipment</h5>
                                <p>Two quantity of single Phase Variac</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">PRPT-16 Setup</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/Ruggedness4Graph.webp" alt="PRPT-16 Setup" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Connection Procedure:</h5>
                                <ol class="list-group list-group-numbered">
                                    <li class="list-group-item bg-info text-white">Connect the output of variacs in the input terminal provided in PRPT-16.</li>
                                    <li class="list-group-item bg-info text-white">Connect the auxiliary power supply.</li>
                                    <li class="list-group-item bg-info text-white">Set watt/Current limit for pass fail.</li>
                                    <li class="list-group-item bg-info text-white">Connect loads.</li>
                                </ol>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Monitoring Process</h4>
                        
                        <p>PRPT-16 continue monitor all the loads. It show Green light for pass loads. If any load is faulty it will show Red light after the channel no. So user can know from far that which load is faulty.</p>
                        
                        <p>User can use Software interface to set switching period for voltages.</p>
                        
                        <h4 class="mt-4">PRPT-16 Software Input Page</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/prpt16.webp" alt="PRPT-16 Software Input Page" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In above image you can see the switching cycle to test any device. User can add many steps of his choice.</p>
                        
                        <p>Graphical analysis of Switching cycle helps to know the cycle time.</p>
                        
                        <h4 class="mt-4">Switching Cycle for Burn In Testing of LED Driver</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/Ruggedness4Cycle.webp" alt="Switching Cycle for burn in testing of LED Driver" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/testing-types/burn-in-testing/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Burn In Testing Guide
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
                                <a href="prpt-16.php">PRPT-16 Programmable Relay Protection Tester</a>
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
                                <a href="img/prpt-16-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>PRPT-16 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/burn-in-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Burn In Testing Procedure
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/switching-cycle-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Switching Cycle Guide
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