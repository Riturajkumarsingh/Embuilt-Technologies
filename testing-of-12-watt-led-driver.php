<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Testing of 12 Watt LED Driver</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">12 Watt LED Driver</li>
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
                        <h2 class="mb-4">Testing of 12 Watt LED Driver</h2>
                        
                        <p class="lead">We are going to test a 12 Watt LED Driver using DTM-1.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Specification of 12 Watt LED Driver:</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Input:</strong> 200~300 Volts AC</li>
                                    <li class="list-group-item"><strong>Output:</strong> 12 Volts 1 Amps</li>
                                </ul>
                            </div>
                        </div>
                        
                        <p>We have taken a led strip to test this led driver.</p>
                        
                        <p>We have made the test specification as:</p>
                        
                        <div class="text-center my-4">
                            <img src="img/Led Driver.webp" alt="Test Specification" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Above specification is set in the DTM-1 Software with model name – LD12V1A</p>
                        
                        <p>Settings transferred to DTM-1 using Software connection through USB Cable.</p>
                        
                        <p>In DTM-1 we have selected the model LD12V1A for testing.</p>
                        
                        <h4 class="mt-4">Test Setup</h4>
                        
                        <p>We have made a testing fixture to connect the LED driver for testing. (See below image)</p>
                        
                        <p>On the DC output load side we have connected a LED Strip.</p>
                        
                        <p>Pen drive is connected left bottom of DTM-1 which stores production data with model no, serial no and date time.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/leddriveretestplan01.webp" alt="Testing Fixture" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Testing Fixture</h4>
                        
                        <p>Above testing fixture helps user to connect the led driver fast and efficient way.</p>
                        
                        <p>On one side we have connected the AC output from the DTM-1 and DC Output of LED Driver connected to DTM-1 DC Input using Fixture DC Connector.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/setting3.webp" alt="Testing Fixture Connection" class="img-fluid rounded shadow">
                        </div>
                        
                        <h4 class="mt-4">Connection</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/Setup1.webp" alt="Back Connection" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Start from left first AC terminal is connected to the AC Input voltage.</p>
                        
                        <p>Second terminal AC Output is connected to testing fixture's AC input (LED Driver input).</p>
                        
                        <p>Third terminal DC Input is connected to the Testing fixture's DC side(LED Driver Output).</p>
                        
                        <p>Fourth terminal DC output is connected to the load(LED strip).</p>
                        
                        <h4 class="mt-4">DTM-1 Readings</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/Connection3.webp" alt="Main Page" class="img-fluid rounded shadow">
                        </div>
                        
                        <h5>Main Page (AC+DC+THD)</h5>
                        
                        <p>On main page we can see the AC Voltage, Current, Watt/PF, Athd%. On second column DC voltage, current, watt and efficiency can be analysed.</p>
                        
                        <p>On right LED Display serial number is showing for production mode. To write data on pendrive we have to press WRITE button.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/Connection.webp" alt="AC Parameters" class="img-fluid rounded shadow">
                        </div>
                        
                        <h5>AC Parameters</h5>
                        
                        <p>Here we can analyze the AC parameters. It shows AC Voltage Current, Watt, Frequency/PF, Voltage thd%, Current thd%, and NET thd (Athd-Vthd)%</p>
                        
                        <div class="text-center my-4">
                            <img src="img/Connection2.webp" alt="DC Parameters" class="img-fluid rounded shadow">
                        </div>
                        
                        <h5>DC Parameters</h5>
                        
                        <p>On this page you can find the DC parameters as DC Voltage, Current, Watt and Efficiency.</p>
                        
                        <p>On below link you can download production test data as csv file.</p>
                        
                        <p>We have save the production data in the pendrive so there is no need of computer at the testing table. You can store data on the pendrive and can see on computer/tab/mobile.</p>
                        
                        <div class="text-center my-3">
                            <a href="img/TestReportData.csv" class="btn btn-primary">
                                <i class="fas fa-file-csv me-2"></i>Download TestReportData.csv
                            </a>
                        </div>
                        
                        <p>We have also done data logging for half an hour.</p>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/live-testing/testing-of-12-watt-led-driver/" 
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
                                <a href="dtm-1.php">DTM-1 Digital Temperature Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="thdpm-1.php">THDPM-1 Total Harmonic Distortion Power Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="prpt-16.php">PRPT-16 Programmable Relay Protection Tester</a>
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
                                <a href="testing-of-laptop-adapter.php">Testing of Laptop Adapter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-0-5-watt-led-bulb.php">Testing of 0.5 Watt Led Bulb</a>
                            </li>
                            <li class="list-group-item">
                                <a href="testing-of-4-watt-led-bulb.php">Testing of 4 Watt Led Bulb</a>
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
                                <a href="img/dtm-1-user-manual.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>DTM-1 User Manual
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/led-driver-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>LED Driver Testing Procedure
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