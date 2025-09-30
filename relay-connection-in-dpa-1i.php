<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Relay Connection in DPA-1i</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Equipments</a></li>
            <li class="breadcrumb-item"><a href="dpa-1i.php">DPA-1i</a></li>
            <li class="breadcrumb-item active text-primary">Relay Connection</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Relay Connection in DPA-1i Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">Relay Connection in DPA-1i</h1>
                <p class="mb-4">The DPA-1i Digital Power Analyzer features built-in relay outputs that can be configured for various control and monitoring applications. This guide explains how to properly connect and configure relays in the DPA-1i for optimal performance.</p>
                
                <div class="mb-4">
                    <h3>Relay Specifications</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Parameter</th>
                                <th>Value</th>
                            </tr>
                            <tr>
                                <td>Number of Relays</td>
                                <td>2 (Form C contacts)</td>
                            </tr>
                            <tr>
                                <td>Contact Rating</td>
                                <td>250V AC / 30V DC, 2A</td>
                            </tr>
                            <tr>
                                <td>Isolation</td>
                                <td>2 kV between contacts and chassis</td>
                            </tr>
                            <tr>
                                <td>Operating Time</td>
                                <td>&lt; 10 ms</td>
                            </tr>
                            <tr>
                                <td>Release Time</td>
                                <td>&lt; 5 ms</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Relay Connection Diagram</h3>
                    <div class="text-center mb-3">
                        <img src="img/dpa-1i-relay-connection.jpg" class="img-fluid rounded" alt="DPA-1i Relay Connection Diagram">
                    </div>
                    <p>The diagram above shows the typical relay connection setup in the DPA-1i. The relay contacts can be used for alarm indication, control of external devices, or automation purposes.</p>
                </div>
                
                <div class="mb-4">
                    <h3>Relay Configuration Options</h3>
                    <p>The DPA-1i relays can be configured for various functions:</p>
                    <ul>
                        <li><strong>Limit Alarm:</strong> Activate when measured parameters exceed predefined limits</li>
                        <li><strong>Pass/Fail Indicator:</strong> Signal test results based on comparison with set criteria</li>
                        <li><strong>Data Logging Trigger:</strong> Start or stop data logging based on specific conditions</li>
                        <li><strong>External Device Control:</strong> Control external equipment based on measurement results</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Setting Up Relay Parameters</h3>
                    <ol>
                        <li>Access the Settings menu on the DPA-1i display</li>
                        <li>Navigate to the Relay Configuration section</li>
                        <li>Select the relay you want to configure (Relay 1 or Relay 2)</li>
                        <li>Choose the operating mode (Alarm, Pass/Fail, etc.)</li>
                        <li>Set the threshold values for activation</li>
                        <li>Configure delay times if needed</li>
                        <li>Save the settings and test the relay operation</li>
                    </ol>
                </div>
                
                <div class="mb-4">
                    <h3>Safety Considerations</h3>
                    <ul>
                        <li>Ensure all power is disconnected before making relay connections</li>
                        <li>Verify the relay contact ratings are suitable for your application</li>
                        <li>Use appropriate wire gauge for the current levels involved</li>
                        <li>Follow proper grounding procedures</li>
                        <li>Test relay operation before connecting to critical equipment</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Troubleshooting Common Issues</h3>
                    <div class="accordion" id="relayTroubleshooting">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Relay Not Operating
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#relayTroubleshooting">
                                <div class="accordion-body">
                                    Check if the relay is properly configured in the settings menu. Verify that the triggering conditions are being met. Ensure there are no loose connections in the relay wiring.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Relay Chattering
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#relayTroubleshooting">
                                <div class="accordion-body">
                                    This may occur when the measured parameter is near the relay threshold. Add hysteresis in the settings or adjust the threshold values to create a wider operating band.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Incorrect Relay Operation
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#relayTroubleshooting">
                                <div class="accordion-body">
                                    Verify the relay logic settings (normally open vs. normally closed). Check if the correct measurement parameter is assigned to the relay trigger.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="dpa-1i.php" class="btn btn-primary">Back to DPA-1i Main Page</a>
                    <div class="mt-3">
                        <a href="#" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>Introduction to DPA-1i</a>
                        <a href="#" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>DPA-1i Connection Diagram</a>
                        <a href="#" class="d-block text-decoration-none"><i class="fas fa-link me-2"></i>DPA-1i Settings Guide</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">DPA-1i Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="img/DPA-1i_manual.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> DPA-1i User Manual</a></li>
                        <li class="mb-3"><a href="img/DPA-1i_datasheet.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> DPA-1i Datasheet</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> DPA-1i Tutorial Videos</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> DPA-1i Connection Diagram</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-cog me-2"></i> DPA-1i Application Settings</a></li>
                        <li class="mb-3"><a href="relay-connection-in-dpa-1i.php" class="text-decoration-none"><i class="fas fa-plug me-2"></i> Relay Connection in DPA-1i</a></li>
                        <li><a href="#" class="text-decoration-none"><i class="fas fa-plug me-2"></i> DPA-1i Accessories</a></li>
                    </ul>
                </div>
                
                <div class="bg-light p-4 rounded mt-4">
                    <h4 class="mb-4">Related Products</h4>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/product1.png" class="img-fluid rounded" style="width: 80px;" alt="DTM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">DTM-1</h6>
                            <p class="mb-0">Digital Tester for LED Drivers</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <img src="img/thdpm meter(1).webp" class="img-fluid rounded" style="width: 80px;" alt="THDPM-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">THDPM-1</h6>
                            <p class="mb-0">Total Harmonics Distortion Power Meter</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <img src="img/pt-ac.jpg" class="img-fluid rounded" style="width: 80px;" alt="PT-AC">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">PT-AC</h6>
                            <p class="mb-0">Production Tester-AC</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Relay Connection in DPA-1i Content End -->

<?php include 'footer.php'; ?>