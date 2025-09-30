<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">PRPT-16 Settings</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Equipments</a></li>
            <li class="breadcrumb-item"><a href="prpt-16.php">PRPT-16</a></li>
            <li class="breadcrumb-item active text-primary">Settings</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- PRPT-16 Settings Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">PRPT-16 Settings Guide</h1>
                <p class="mb-4">This guide provides detailed instructions for configuring and setting up your PRPT-16 testing equipment for optimal performance in burn-in and ruggedness testing applications.</p>
                
                <div class="mb-4">
                    <h3>Initial Setup</h3>
                    <ol>
                        <li>Connect the PRPT-16 to a stable power source</li>
                        <li>Connect your voltage sources to the dual relay inputs (SV1 and SV2)</li>
                        <li>Connect your loads to the 16 output channels</li>
                        <li>Power on the device and allow it to initialize</li>
                    </ol>
                </div>
                
                <div class="mb-4">
                    <h3>Rotatory Switch Modes</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">1. Prog Mode</h5>
                                    <p class="card-text">Voltage switching is controlled by software settings. Use this mode for automated testing sequences.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">2. Rapid Mode</h5>
                                    <p class="card-text">Switching is controlled by settings entered directly on the PRPT-16 using buttons.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">3. SV1 Mode</h5>
                                    <p class="card-text">Only relay one is activated, applying the voltage source connected to this relay.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">4. SV2 Mode</h5>
                                    <p class="card-text">Only relay two is activated, applying the voltage source connected to this relay.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">5. Off Mode</h5>
                                    <p class="card-text">No voltage is applied to the output. Use this position for safety when connecting/disconnecting loads.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Setting Load Limits</h3>
                    <p>The PRPT-16 allows you to set both high and low limits for each of the 16 channels:</p>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Using Software Interface (Prog Mode)</h4>
                            <ol>
                                <li>Connect the PRPT-16 to your computer via USB</li>
                                <li>Launch the PRPT-16 configuration software</li>
                                <li>Select the channel you want to configure</li>
                                <li>Enter the desired high and low limits for voltage, current, and power</li>
                                <li>Save the settings to the device</li>
                            </ol>
                        </div>
                        <div class="col-md-6">
                            <h4>Using Device Buttons (Rapid Mode)</h4>
                            <ol>
                                <li>Use the UP/DOWN buttons to navigate to the channel</li>
                                <li>Press the SET button to enter configuration mode</li>
                                <li>Navigate to the limit setting you want to change</li>
                                <li>Use UP/DOWN to adjust the value</li>
                                <li>Press SET to confirm each setting</li>
                            </ol>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Program Mode Configuration</h3>
                    <p>The program mode allows you to create complex testing sequences:</p>
                    <ol>
                        <li>Open the PRPT-16 software on your computer</li>
                        <li>Create a new test sequence or load an existing one</li>
                        <li>Define switching steps with timing parameters:
                            <ul>
                                <li>ON time duration</li>
                                <li>OFF time duration</li>
                                <li>Voltage source selection (SV1 or SV2)</li>
                                <li>Number of cycles</li>
                            </ul>
                        </li>
                        <li>Set pass/fail criteria for each step</li>
                        <li>Transfer the program to the PRPT-16 via USB</li>
                        <li>Select Prog mode on the rotatory switch to run the sequence</li>
                    </ol>
                    <div class="alert alert-info mt-3">
                        <strong>Program Persistence Feature:</strong> The PRPT-16 saves the step as they are completed. If the device is powered off during testing, it will resume from the last completed step when restarted in Program mode.
                    </div>
                </div>
                
                <div class="mb-4">
                    <h3>Display Navigation</h3>
                    <p>Navigate the LCD display using the UP/DOWN buttons:</p>
                    <ul>
                        <li><strong>UP/DOWN Buttons:</strong> Scroll through display options and parameters</li>
                        <li><strong>SET Button:</strong> Enter settings mode or confirm selections</li>
                        <li>The display shows individual load parameters, settings, and switching voltages</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>LED Indicators</h3>
                    <p>Each of the 16 channels has green and red LED indicators:</p>
                    <ul>
                        <li><span class="badge bg-success">Green LED</span>: Load is connected and operating within limits</li>
                        <li><span class="badge bg-danger">Red LED</span>: Load has failed or is operating outside set limits</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Data Logging and Reporting</h3>
                    <p>Configure data logging settings:</p>
                    <ol>
                        <li>Connect a USB drive to the PRPT-16</li>
                        <li>Enable logging in the software or device settings</li>
                        <li>Data is automatically saved with timestamps</li>
                        <li>Generate PDF reports using the software interface</li>
                    </ol>
                </div>
                
                <div class="mb-4">
                    <h3>Troubleshooting Common Issues</h3>
                    <div class="accordion" id="settingsTroubleshooting">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Device Not Responding
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#settingsTroubleshooting">
                                <div class="accordion-body">
                                    Check power connections and ensure the device is properly initialized. Verify that all cables are securely connected.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Incorrect Load Readings
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#settingsTroubleshooting">
                                <div class="accordion-body">
                                    Verify load connections and check that limits are properly set. Ensure the correct voltage source is selected.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Software Connection Issues
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#settingsTroubleshooting">
                                <div class="accordion-body">
                                    Check USB cable connection and ensure the correct drivers are installed. Restart both the software and the PRPT-16 device.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="prpt-16.php" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Back to PRPT-16 Main Page</a>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">PRPT-16 Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="img/PRPT-16_Manual.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> PRPT-16 User Manual</a></li>
                        <li class="mb-3"><a href="img/PRPT-16_Catalog.pdf" target="_blank" class="text-decoration-none"><i class="fas fa-download me-2"></i> PRPT-16 Datasheet</a></li>
                        <li class="mb-3"><a href="https://www.youtube.com/watch?v=iauSPF1HIfU" target="_blank" class="text-decoration-none"><i class="fas fa-video me-2"></i> PRPT-16 Tutorial Video</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> PRPT-16 Connection Diagram</a></li>
                        <li class="mb-3"><a href="prpt-16-settings.php" class="text-decoration-none"><i class="fas fa-cog me-2"></i> PRPT-16 Settings</a></li>
                        <li><a href="#" class="text-decoration-none"><i class="fas fa-plug me-2"></i> PRPT-16 Accessories</a></li>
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
                            <img src="img/asc-1.jpg" class="img-fluid rounded" style="width: 80px;" alt="ASC-1">
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1">ASC-1</h6>
                            <p class="mb-0">Automatic Switcher & Counter</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- PRPT-16 Settings Content End -->

<?php include 'footer.php'; ?>