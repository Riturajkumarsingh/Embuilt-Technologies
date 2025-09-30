<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">THDPM-1 Log On Connect Mode</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="open-sidebar">Testing Equipments</a></li>
            <li class="breadcrumb-item"><a href="thdpm-1.php">THDPM-1</a></li>
            <li class="breadcrumb-item active text-primary">THDPM-1 Log On Connect Mode</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- THDPM-1 Log On Connect Mode Content Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.2s">
                <h1 class="display-4 mb-4">THDPM-1 Log On Connect Mode</h1>
                
                <div class="mb-4">
                    <h3>Introduction</h3>
                    <p>The Log On Connect feature in THDPM-1 is designed for production environments where continuous testing of multiple devices is required. This feature automates the data logging process, eliminating the need for manual intervention.</p>
                </div>
                
                <div class="mb-4">
                    <h3>How It Works</h3>
                    <ol>
                        <li><strong>Connect a new load:</strong> When a new device is connected to the THDPM-1, the system automatically detects it.</li>
                        <li><strong>Automatic data logging:</strong> The meter logs all relevant data to the connected pen drive with a unique serial number.</li>
                        <li><strong>Disconnect the load:</strong> When the device is disconnected, the system automatically increments the serial number for the next test.</li>
                        <li><strong>No manual operation required:</strong> The entire process happens automatically without requiring the operator to press any buttons.</li>
                    </ol>
                </div>
                
                <div class="mb-4">
                    <h3>Benefits</h3>
                    <ul>
                        <li>Increased productivity in production environments</li>
                        <li>Elimination of human error in data logging</li>
                        <li>Continuous operation without manual intervention</li>
                        <li>Automatic serial number management</li>
                        <li>Seamless integration with existing production workflows</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Requirements</h3>
                    <ul>
                        <li>THDPM-1 device with Log On Connect feature enabled</li>
                        <li>USB pen drive (up to 16GB supported)</li>
                        <li>Proper device connections</li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h3>Setup Instructions</h3>
                    <ol>
                        <li>Connect the pen drive to the THDPM-1 USB port</li>
                        <li>Ensure the Log On Connect feature is enabled in the settings</li>
                        <li>Connect your device under test to the THDPM-1</li>
                        <li>Data will automatically be logged when the device is detected</li>
                        <li>Disconnect the device when testing is complete</li>
                        <li>The system will automatically prepare for the next test with an incremented serial number</li>
                    </ol>
                </div>
                
                <div class="mt-4">
                    <a href="thdpm-1.php" class="btn btn-primary">Back to THDPM-1 Main Page</a>
                    <div class="mt-3">
                        <a href="introduction-to-thdpm-1.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>Introduction of THDPM-1</a>
                        <a href="0-5-watt-led-bulb-harmonics-report.php" class="d-block mb-1 text-decoration-none"><i class="fas fa-link me-2"></i>5W bulb harmonic testing report</a>
                        <a href="test-report.php" class="d-block text-decoration-none"><i class="fas fa-link me-2"></i>THDPM-1 Test report</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light p-4 rounded">
                    <h4 class="mb-4">THDPM-1 Resources</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> THDPM-1 User Manual</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-download me-2"></i> THDPM-1 Datasheet</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-video me-2"></i> THDPM-1 Tutorial Video</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i> THDPM-1 Connection Diagram</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-cog me-2"></i> THDPM-1 Application Setting</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-sliders-h me-2"></i> THDPM-1 Model Selection Setting</a></li>
                        <li class="mb-3"><a href="#" class="text-decoration-none"><i class="fas fa-volume-up me-2"></i> THDPM-1 Buzzer Type Setting</a></li>
                        <li><a href="thdpm-1-log-on-connect-mode.php" class="text-decoration-none"><i class="fas fa-plug me-2"></i> THDPM-1 Log On Connect Setting</a></li>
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
<!-- THDPM-1 Log On Connect Mode Content End -->

<?php include 'footer.php'; ?>