<?php include('header.php'); ?>

<div class="container" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="row align-items-center">
        <!-- Left Side: Information -->
        <div class="col-lg-5 mb-5 mb-lg-0">
            <h2 class="display-5 fw-bold mb-4">Let's Innovate Together</h2>
            <p class="text-light mb-4">
                Based in <span class="text-primary fw-bold">Sunderland</span>, AI-Solutions is committed to delivering the future of work. 
                Share your specific job requirements with us so we can gauge how our AI software solutions can support your team.
            </p>
            <ul class="list-unstyled text-light">
                <li class="mb-3"><i class="fa-solid fa-check text-primary me-2"></i> Affordable Prototyping Solutions</li>
                <li class="mb-3"><i class="fa-solid fa-check text-primary me-2"></i> Proactive DEX Software</li>
                <li class="mb-3"><i class="fa-solid fa-check text-primary me-2"></i> No account creation required</li>
            </ul>
        </div>

        <!-- Right Side: The Form -->
        <div class="col-lg-7">
            <div class="feature-card shadow-lg p-5">
                <h3 class="fw-bold mb-4 text-white">Project Inquiry Form</h3>
                <form action="submit.php" method="POST">
                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <!-- Email Address -->
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                        </div>
                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+44..." required>
                        </div>
                        <!-- Company Name -->
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">Company Name</label>
                            <input type="text" name="company_name" class="form-control" placeholder="Acme Corp">
                        </div>
                        <!-- Country Selection -->
<div class="col-md-6">
    <label class="form-label small text-secondary">Country</label>
    <select name="country" class="form-select custom-select" required>
        <option value="" disabled selected>Select your country</option>
        <option value="United Kingdom">United Kingdom</option>
        <option value="Nepal">Nepal</option>
        <option value="United States">United States</option>
        <option value="Germany">Germany</option>
        <option value="India">India</option>
        <option value="Australia">Australia</option>
        <option value="Canada">Canada</option>
        <option value="Japan">Japan</option>
        <option value="Other">Other</option>
    </select>
</div>
                        <!-- Job Title -->
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">Job Title</label>
                            <input type="text" name="job_title" class="form-control" placeholder="Engineering Lead">
                        </div>
                        <!-- Job Details -->
                        <div class="col-12">
                            <label class="form-label small text-secondary">Specific Job Requirements / Details</label>
                            <textarea name="job_details" class="form-control" rows="5" placeholder="Describe the issues you'd like our AI to address..." required></textarea>
                        </div>
                        <!-- Submit Button -->
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Submit Requirements</button>
                            <p class="text-center text-muted small mt-3">By submitting, you agree to our mission of delivering the future of DEX.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>