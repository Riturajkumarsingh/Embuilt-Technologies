<?php include 'navbar.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">How to Measure Ripple of DC Power Supply</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="index-testing.php">Testing Examples</a></li>
            <li class="breadcrumb-item active text-primary">Ripple Measurement</li>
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
                        <h2 class="mb-4">How to Measure the Ripple of DC Power Supply or SMPS or LED Driver</h2>
                        
                        <h4 class="mt-4">What is Ripple? Why would you like to measure it?</h4>
                        
                        <p>Ripple is the small unwanted residual periodic variation of the direct current (dc) output of a power supply which has been derived from an alternating current (ac) source.</p>
                        
                        <p>This ripple is due to incomplete suppression of the alternating waveform within the power supply.</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <p class="mb-0"><strong>In AC to DC converters</strong>, AC voltage is apparent.</p>
                                <p class="mb-0"><strong>But in DC-DC converters</strong>, we are switching the input DC. This results in the ripple being introduced.</p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">Waveform Analysis</h4>
                        
                        <div class="text-center my-4">
                            <img src="img/5VDC.webp" alt="DC Supply and Ripple Waveform" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>The below waveform shows the DC Supply and Ripple or AC Component in a AC-DC Supply.</p>
                        
                        <p>Looking at this level, it looks like a constant DC is achieved.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/ACRipple.webp" alt="SMPS simulation shows constant dc voltage" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Looks like we have a constant DC 5.0V here</p>
                        
                        <div class="text-center my-4">
                            <img src="img/SMPSDC.webp" alt="DC ripple in the SMPS" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>Looking closely, we can see a distinct voltage ripple</p>
                        
                        <h4 class="mt-4">How you can measure ripple by Instrumentation available on Production Shop Floor?</h4>
                        
                        <p>We needs to test a SMPS with the following output ratings:</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">5V, 1A. Tolerance 2%</h5>
                            </div>
                        </div>
                        
                        <p>We are going to test this SMPS at no load condition.</p>
                        
                        <p>I am using a Fluke 115 Multimeter. Note that the Selector is on DC Volts</p>
                        
                        <div class="text-center my-4">
                            <img src="img/SMPSDC.webp" alt="Electronic Meter shows 5.040V dc" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>When we check DC Voltage it shows 5.040V</p>
                        
                        <p>This is within the claimed tolerance level of 2%.</p>
                        
                        <div class="card bg-warning mb-4">
                            <div class="card-body">
                                <h5 class="card-title">The question still remains, what is the Ripple it is giving at No load?</h5>
                            </div>
                        </div>
                        
                        <p>Next we select the AC Voltage on the Multimeter.</p>
                        
                        <div class="text-center my-4">
                            <img src="img/ACRipple.webp" alt="AC Voltage present with DC" class="img-fluid rounded shadow">
                        </div>
                        
                        <p>In above image you can see the AC Voltage present with DC.</p>
                        
                        <p>The ripple voltage is 0.021 V. That is, 21mV.</p>
                        
                        <div class="alert alert-success">
                            <h5 class="alert-heading">This is the way ripple is measured.</h5>
                            <p class="mb-0">And according to us, this is the way ripple is measured.</p>
                        </div>
                        
                        <h4 class="mt-4">How to Calculate Ripple Percentage</h4>
                        
                        <p>Here we are going to calculate ripple percentage.</p>
                        
                        <p>Ripple percentage in DC supply is calculated by below formula:</p>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">Percentage Ripple = (output AC component/Output DC Component) * 100</h5>
                            </div>
                        </div>
                        
                        <p>For above example:</p>
                        
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">Ripple Percentage = (21mV / 5.040V) * 100 = 0.41%</h5>
                            </div>
                        </div>
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <p class="mb-0">We have seen is testing laboratories also, that this is the accepted method.</p>
                                <p class="mb-0">If you find any difference, or you can send feedback, please do so at <a href="mailto:leddrivertesting@gmail.com">leddrivertesting@gmail.com</a></p>
                            </div>
                        </div>
                        
                        <h4 class="mt-4">More Resources</h4>
                        
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title">Video on Ripple Power Supply</h5>
                                <p class="card-text">Another Video of interest, explaining ripple voltage is by EEVBlog</p>
                                <a href="https://www.youtube.com/watch?v=example" class="btn btn-light" target="_blank">
                                    <i class="fas fa-play-circle me-2"></i>Watch Video
                                </a>
                            </div>
                        </div>
                        
                        <p>This video shows how to measure and analyse the ripple in any SMPS.</p>
                        
                        <p>Ripple is generated due to charge and discharge of capacitor. Noise is everything else on high frequency.</p>
                        
                        <p>This videos shows the difference between Analog and digital oscilloscope. It shows the waveform in both oscilloscopes.</p>
                        
                        <p>Digital oscilloscope may be slow due to high calculations and analog is fast.</p>
                        
                        <p>Ripple measurement is also depend on connection type between scope and supply.</p>
                        
                        <p>There is an internal resistance presence on probes. due to which waveform may be looking distorted more.</p>
                        
                        <p>This video also stated the bandwidth of ripple voltage present in SMPS. This Video shows the analysis of 5V 2A power supply. It contains 2mV ripple of 20MHz Bandwidth.</p>
                        
                        <div class="text-center mt-4">
                            <a href="https://mediumseagreen-badger-964419.hostingersite.com/testing-types/others/ripple-of-dc-power-supply/" 
                               class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Full Ripple Measurement Guide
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
                                <a href="spea-1.php">SPEA-1 Harmonic Analyzer</a>
                            </li>
                            <li class="list-group-item">
                                <a href="thdpm-1.php">THDPM-1 Total Harmonic Distortion Power Meter</a>
                            </li>
                            <li class="list-group-item">
                                <a href="dpa-1.php">DPA-1 Digital Power Analyzer</a>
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
                                <a href="img/ripple-measurement-guide.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Ripple Measurement Guide
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/smps-testing-procedure.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>SMPS Testing Procedure
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="img/power-supply-specifications.pdf" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Power Supply Specifications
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