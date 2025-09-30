<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Short Circuit Protection for Testing Equipment</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Short Circuit Protection</li>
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
                        <h2 class="mb-4">How to Provide Short Circuit Protection to Testing Equipment</h2>
                        
                        <p class="lead">When a large number of drivers / LED bulbs are tested, some could be shorted from inside.</p>
                        
                        <p>This can damage the electronics testing equipment.</p>
                        
                        <p>The below illustration explains how to provide short circuit protection.</p>
                        
                        <h4 class="mt-4">Image 1: Connection diagram of 5 Watt LED bulb with testing equipment</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/load.webp" alt="Connection diagram of 5 Watt led bulb with testing equipment" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In the above example, a LED bulb is being tested. The power strip is used to power the DPA-1 (using the black power cord). Also, the Red/Black wire is used as input power for the LED bulb.</p>
                        
                        <h4 class="mt-4">Image 2: Connection diagram of incandescent bulb with testing equipment</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/20170328_112808.webp" alt="Connection diagram of incandescent bulb with testing equipment" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>We have provided short circuit protection by connecting incandescent bulb (100 W) in series, which has low resistance.</p>
                        
                        <h4 class="mt-4">Image 3: Incandescent bulb connection</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/incandesent.webp" alt="Incandescent bulb connection" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Have a closer look for the series connection on incandescent bulb</p>
                        
                        <h4 class="mt-4">Image 4: Shorted load demonstration</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/short ckt.webp" alt="Shorted load demonstration" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Just see that we have shorted the load by wire. What happens?</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>Short circuit protection in LED driver testing for 5 watt LED bulb at 230 voltage.</strong> The Incandescent bulb lights up indicating a short to the operator.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Going Into More Technical Details</h4>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Example of short circuit protection for 5 watt LED bulb connected to 230 voltage</h5>
                            </div>
                        </div>
                        
                        <h5>Calculation of resistance for 5 watt LED bulb and 200 watt incandescent bulb in short circuit protection</h5>
                        
                        <div class="table-responsive my-4">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Parameter</th>
                                        <th>5 Watt LED Bulb</th>
                                        <th>200 Watt Incandescent Bulb</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Voltage</td>
                                        <td>230V</td>
                                        <td>230V</td>
                                    </tr>
                                    <tr>
                                        <td>Power</td>
                                        <td>5W</td>
                                        <td>200W</td>
                                    </tr>
                                    <tr>
                                        <td>Current</td>
                                        <td>21.7mA</td>
                                        <td>869.6mA</td>
                                    </tr>
                                    <tr>
                                        <td>Resistance</td>
                                        <td>10,580Ω</td>
                                        <td>60.8Ω</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h5>5 Watt LED Bulb Testing at 400 Voltage</h5>
                        
                        <p>For this problem we provide a circuit diagram in above page.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/005.webp" alt="High voltage short circuit protection circuit diagram" class="img-fluid rounded shadow">
                        </div>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Protection Mechanism Explanation</h5>
                                <p class="mb-0">When a short circuit occurs, the incandescent bulb acts as a current limiter due to its low resistance compared to the LED driver. This prevents excessive current from flowing through the testing equipment, protecting it from damage.</p>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/short-circuit-protection/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Protection Guide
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
                                <a href="dpa-1.php">DPA-1 Digital Power Analyzer</a>
                            </li>
                            <li class="list-group-item">
                                <a href="dtm-1.php">DTM-1 Digital Temperature Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="spea-1.php">SPEA-1 Harmonic Analyzer</a>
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
                                <a href="img/short-circuit-protection-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Short Circuit Protection Guide
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/safety-procedures.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Safety Procedures
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/electrical-calculations.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Electrical Calculations Reference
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