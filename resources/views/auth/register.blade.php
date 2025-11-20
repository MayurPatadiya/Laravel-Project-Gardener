<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSRF Token is crucial for Laravel AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gardener Registration - GardenPro</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Design System --- */
        :root {
            --primary: #2e7d32;
            --primary-light: #e8f5e9;
            --text-dark: #333;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- Container & Layout --- */
        .register-container {
            max-width: 800px;
            width: 100%;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .reg-header {
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            background: white;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--primary);
        }

        /* --- Wizard Progress Steps --- */
        .progress-area {
            padding: 2rem;
            background: #fafafa;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }

        .step-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #e0e0e0;
            transform: translateY(-50%);
            z-index: 1;
        }

        .step-line-fill {
            position: absolute;
            top: 50%;
            left: 0;
            height: 4px;
            background: var(--primary);
            transform: translateY(-50%);
            z-index: 1;
            transition: width 0.4s ease;
        }

        .step-circle {
            width: 35px;
            height: 35px;
            background: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            position: relative;
            z-index: 2;
            border: 3px solid white;
            transition: all 0.4s ease;
        }

        .step-circle.active {
            background: var(--primary);
            transform: scale(1.1);
        }

        .step-circle.completed {
            background: var(--primary);
        }

        /* --- Form Area --- */
        .form-area {
            padding: 2rem 3rem;
            flex: 1;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .form-control,
        .form-select {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .upload-zone {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .upload-zone:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .reg-footer {
            padding: 1.5rem 3rem;
            background: white;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
        }

        /* --- Buttons --- */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 0.6rem 2rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #1b5e20;
            border-color: #1b5e20;
        }

        .btn-success {
            background-color: #388e3c !important;
            border-color: #388e3c !important;
        }

        .btn-outline-secondary {
            border-color: #ccc;
            color: #666;
        }

        /* --- Preview & Validation --- */
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            margin-top: 1rem;
        }

        .preview-img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .is-invalid {
            border-color: #dc3545 !important;
            background-image: none !important;
            /* Remove default bootstrap X icon */
        }

        .invalid-feedback {
            display: none;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            color: #dc3545;
        }

        .is-invalid~.invalid-feedback {
            display: block;
        }

        /* --- Modals & Toasts --- */
        #toastContainer {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1050;
        }

        .custom-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .custom-modal {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 400px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div id="toastContainer"></div>

    <!-- Loading Modal -->
    <div id="loadingModal" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5 class="mt-3 fw-bold">Submitting Application</h5>
            <p class="text-muted">Please wait while we process your details...</p>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="custom-modal-backdrop">
        <div class="custom-modal">
            <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
            <h5 class="fw-bold">Application Successful!</h5>
            <p class="text-muted">Your profile has been submitted for review. Redirecting to login...</p>
            <!-- This button action is set dynamically via JS -->
            <button type="button" class="btn btn-success mt-2" id="successBtn">Great!</button>
        </div>
    </div>

    <div class="register-container">
        <!-- 1. Header -->
        <div class="reg-header">
            <i class="fas fa-leaf logo-icon"></i>
            <h4 class="fw-bold mt-2 mb-0 text-dark">Gardener Application</h4>
            <p class="text-muted small mb-0">Join our professional network</p>
        </div>

        <!-- 2. Progress Bar -->
        <div class="progress-area">
            <div class="step-indicator">
                <div class="step-line"></div>
                <div class="step-line-fill" id="progressFill" style="width: 0%"></div>

                <div class="step-circle active" data-step="1">1</div>
                <div class="step-circle" data-step="2">2</div>
                <div class="step-circle" data-step="3">3</div>
                <div class="step-circle" data-step="4">4</div>
                <div class="step-circle" data-step="5">5</div>
            </div>
            <div class="text-center mt-2">
                <small class="fw-bold text-primary" id="stepLabel">Basic Information</small>
            </div>
        </div>

        <!-- 3. Form Content -->
        <div class="form-area">
            <!-- Note: action is used by JS fetch, enctype required for files -->
            <form id="gardenerForm" action="{{ route('register.submit') }}" method="POST"
                enctype="multipart/form-data">

                <input type="hidden" name="role" value="gardener">

                <!-- STEP 1: Basics -->
                <div class="form-step active" id="step1">
                    <h5 class="fw-bold mb-3">Basic Information</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. John Doe"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+1 234 567 8900"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="******" required>
                            <div class="invalid-feedback">Passwords must match.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="******" required>
                            <div class="invalid-feedback">Passwords must match.</div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Professional Profile -->
                <div class="form-step" id="step2">
                    <h5 class="fw-bold mb-3">Professional Profile</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Short Bio</label>
                            <textarea name="bio" class="form-control" rows="3" placeholder="Tell us about your experience..."
                                required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Experience Level</label>
                            <select name="experience" class="form-select" required>
                                <option value="">Select...</option>
                                <option value="1-2">1-2 Years</option>
                                <option value="3-5">3-5 Years</option>
                                <option value="5+">5+ Years</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hourly Rate ($)</label>
                            <input type="number" name="hourly_rate" class="form-control" placeholder="25" required
                                min="1">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Skills (Select all that apply)</label>
                            <div class="d-flex flex-wrap gap-2" data-required-group="skills">
                                <input type="checkbox" class="btn-check" id="skill1" name="skills[]"
                                    value="Mowing">
                                <label class="btn btn-outline-secondary btn-sm rounded-pill" for="skill1">Lawn
                                    Mowing</label>

                                <input type="checkbox" class="btn-check" id="skill2" name="skills[]"
                                    value="Pruning">
                                <label class="btn btn-outline-secondary btn-sm rounded-pill" for="skill2">Tree
                                    Pruning</label>

                                <input type="checkbox" class="btn-check" id="skill3" name="skills[]"
                                    value="Landscaping">
                                <label class="btn btn-outline-secondary btn-sm rounded-pill"
                                    for="skill3">Landscaping</label>

                                <input type="checkbox" class="btn-check" id="skill4" name="skills[]"
                                    value="Pest Control">
                                <label class="btn btn-outline-secondary btn-sm rounded-pill" for="skill4">Pest
                                    Control</label>
                            </div>
                            <!-- Specific error containers for complex fields -->
                            <small class="text-danger mt-1" id="skillsError" style="display:none;">Please select at
                                least one skill.</small>
                            <div class="invalid-feedback d-block" id="serverSkillsError" style="display:none"></div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Portfolio -->
                <div class="form-step" id="step3">
                    <h5 class="fw-bold mb-3">Portfolio</h5>
                    <div class="upload-zone" onclick="document.getElementById('portfolioInput').click()">
                        <i class="fas fa-cloud-upload-alt fs-1 text-secondary mb-2"></i>
                        <p class="mb-0 text-muted">Click to upload images of your past work</p>
                        <small class="text-muted">(Max 5 images, JPEG/PNG)</small>
                        <input type="file" id="portfolioInput" name="portfolio[]" multiple accept="image/*"
                            hidden>
                    </div>
                    <div class="preview-grid" id="portfolioPreview"></div>
                    <small class="text-danger mt-1" id="portfolioError" style="display:none;">Please upload at least
                        one image.</small>
                    <div class="invalid-feedback d-block" id="serverPortfolioError" style="display:none"></div>
                </div>

                <!-- STEP 4: KYC -->
                <div class="form-step" id="step4">
                    <h5 class="fw-bold mb-3">Identity Verification (KYC)</h5>
                    <div class="alert alert-light border text-muted small">
                        <i class="fas fa-info-circle me-1"></i> Your documents are stored securely and only used for
                        verification.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Government ID (Front & Back)</label>
                        <input type="file" name="kyc_id" class="form-control" accept=".pdf,.jpg,.png" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Proof of Address (Utility Bill)</label>
                        <input type="file" name="kyc_address" class="form-control" accept=".pdf,.jpg,.png"
                            required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label small text-muted" for="termsCheck">
                            I certify that the documents uploaded are valid and belong to me.
                        </label>
                    </div>
                </div>

                <!-- STEP 5: Review -->
                <div class="form-step" id="step5">
                    <div class="text-center py-4">
                        <div class="mb-3 text-success">
                            <i class="fas fa-check-circle" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="fw-bold">Almost Done!</h4>
                        <p class="text-muted">Please review your information before submitting.</p>
                    </div>

                    <div class="card bg-light border-0 p-3 mb-3">
                        <small class="d-block text-muted fw-bold text-uppercase">Profile Summary</small>
                        <div class="d-flex justify-content-between mt-2 border-bottom pb-2">
                            <span>Name:</span>
                            <span class="fw-medium" id="reviewName">-</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 border-bottom pb-2">
                            <span>Email:</span>
                            <span class="fw-medium" id="reviewEmail">-</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 border-bottom pb-2">
                            <span>Experience:</span>
                            <span class="fw-medium" id="reviewExp">-</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Hourly Rate:</span>
                            <span class="fw-medium" id="reviewRate">-</span>
                        </div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label small">I agree to the Terms of Service and Privacy
                            Policy.</label>
                    </div>
                </div>

            </form>
        </div>

        <!-- 4. Footer Navigation -->
        <div class="reg-footer">
            <button type="button" class="btn btn-outline-secondary" id="prevBtn" disabled>Back</button>
            <button type="button" class="btn btn-primary" id="nextBtn">Next <i
                    class="fas fa-arrow-right ms-1"></i></button>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Helper Functions ---
            const $id = (id) => document.getElementById(id);
            const $$ = (selector) => document.querySelectorAll(selector);

            // --- Configuration ---
            let currentStep = 1;
            const totalSteps = 5;
            const stepLabels = [
                "Basic Information",
                "Professional Profile",
                "Portfolio Upload",
                "Identity Verification",
                "Review & Submit"
            ];

            // --- Elements ---
            const form = $id('gardenerForm');
            const nextBtn = $id('nextBtn');
            const prevBtn = $id('prevBtn');
            const progressFill = $id('progressFill');
            const stepLabel = $id('stepLabel');
            const portfolioInput = $id('portfolioInput');
            const portfolioPreview = $id('portfolioPreview');
            const steps = $$('.form-step');
            const stepCircles = $$('.step-circle');
            const loadingModal = $id('loadingModal');
            const successModal = $id('successModal');
            const successBtn = $id('successBtn');

            // --- Toast Function ---
            function showToast(type, message) {
                const toastContainer = $id('toastContainer');
                const colorClass = type === 'danger' ? 'alert-danger' : (type === 'success' ? 'alert-success' :
                    'alert-warning');
                const icon = type === 'danger' ? 'fa-times-circle' : (type === 'success' ? 'fa-check-circle' :
                    'fa-exclamation-triangle');

                const toast = document.createElement('div');
                toast.className = `alert ${colorClass} alert-dismissible fade show shadow-sm`;
                toast.style.cssText = 'width: 350px; margin-bottom: 0.5rem; border: none;';
                toast.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas ${icon} me-2"></i>
                        <div>${message}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                toastContainer.appendChild(toast);
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getInstance(toast) || new bootstrap.Alert(toast);
                    bsAlert.close();
                }, 5000);
            }

            // --- Modal Control ---
            function showLoadingModal() {
                loadingModal.style.display = 'flex';
            }

            function hideLoadingModal() {
                loadingModal.style.display = 'none';
            }

            function showSuccessModal() {
                successModal.style.display = 'flex';
            }

            // --- Form Navigation Logic ---
            function updateUI() {
                // 1. Show correct step
                steps.forEach(step => step.classList.remove('active'));
                $id(`step${currentStep}`).classList.add('active');

                // 2. Update Progress Bar
                const percent = ((currentStep - 1) / (totalSteps - 1)) * 100;
                progressFill.style.width = percent + '%';

                // 3. Update Circles
                stepCircles.forEach((el, index) => {
                    const stepNum = index + 1;
                    el.className = 'step-circle';
                    el.textContent = stepNum;
                    if (stepNum < currentStep) {
                        el.classList.add('completed');
                        el.innerHTML = '<i class="fas fa-check" style="font-size: 0.8rem;"></i>';
                    } else if (stepNum === currentStep) {
                        el.classList.add('active');
                    }
                });

                // 4. Update Labels & Buttons
                stepLabel.textContent = stepLabels[currentStep - 1];
                prevBtn.disabled = currentStep === 1;

                if (currentStep === totalSteps) {
                    nextBtn.innerHTML = 'Submit Application <i class="fas fa-paper-plane ms-1"></i>';
                    nextBtn.classList.replace('btn-primary', 'btn-success');
                    populateReview();
                } else {
                    nextBtn.innerHTML = 'Next <i class="fas fa-arrow-right ms-1"></i>';
                    nextBtn.classList.replace('btn-success', 'btn-primary');
                }
            }

            function populateReview() {
                $id('reviewName').textContent = form.elements.name.value || '-';
                $id('reviewEmail').textContent = form.elements.email.value || '-';
                const exp = form.elements.experience;
                $id('reviewExp').textContent = exp.options[exp.selectedIndex]?.text || '-';
                $id('reviewRate').textContent = '$' + (form.elements.hourly_rate.value || '0');
            }

            // --- Client-Side Validation ---
            function validateStep(step) {
                const currentStepEl = $id(`step${step}`);
                let isValid = true;
                let firstInvalid = null;

                // 1. Standard inputs
                currentStepEl.querySelectorAll('input[required], select[required], textarea[required]').forEach(
                    input => {
                        let valid = true;
                        if (input.type === 'checkbox') {
                            if (!input.checked) valid = false;
                        } else if (!input.value.trim()) {
                            valid = false;
                        }

                        // Password Match Check
                        if (step === 1 && (input.name === 'password' || input.name ===
                            'password_confirmation')) {
                            const p1 = $id('password').value;
                            const p2 = $id('password_confirmation').value;
                            if (p1 !== p2 || p1.length < 8) valid =
                            false; // Min 8 char check matching controller
                        }

                        if (!valid) {
                            input.classList.add('is-invalid');
                            isValid = false;
                            if (!firstInvalid) firstInvalid = input;
                        } else {
                            input.classList.remove('is-invalid');
                        }
                    });

                // 2. Skills (Step 2)
                if (step === 2) {
                    const skills = currentStepEl.querySelectorAll('[name="skills[]"]:checked');
                    if (skills.length === 0) {
                        isValid = false;
                        $id('skillsError').style.display = 'block';
                    } else {
                        $id('skillsError').style.display = 'none';
                    }
                }

                // 3. Portfolio (Step 3)
                if (step === 3) {
                    if (portfolioInput.files.length === 0) {
                        isValid = false;
                        $id('portfolioError').style.display = 'block';
                    } else {
                        $id('portfolioError').style.display = 'none';
                    }
                }

                if (!isValid && firstInvalid) {
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    showToast('warning', 'Please complete all required fields.');
                }
                return isValid;
            }

            // --- Server Error Handling Helper ---
            function handleServerErrors(errors) {
                let firstErrorField = null;
                let stepWithError = null;

                // Mapping fields to steps for auto-navigation
                const fieldStepMap = {
                    'name': 1,
                    'email': 1,
                    'phone': 1,
                    'password': 1,
                    'bio': 2,
                    'experience': 2,
                    'hourly_rate': 2,
                    'skills': 2,
                    'portfolio': 3,
                    'kyc_id': 4,
                    'kyc_address': 4
                };

                Object.keys(errors).forEach(key => {
                    const message = errors[key][0];
                    let fieldName = key;

                    // Handle array validation keys like 'portfolio.0'
                    if (key.includes('.')) {
                        fieldName = key.split('.')[0];
                    }

                    // Determine which step has the error
                    const step = fieldStepMap[fieldName] || 1;
                    if (!stepWithError || step < stepWithError) {
                        stepWithError = step;
                    }

                    // Visual Feedback
                    if (fieldName === 'skills') {
                        const el = $id('serverSkillsError');
                        el.textContent = message;
                        el.style.display = 'block';
                    } else if (fieldName === 'portfolio') {
                        const el = $id('serverPortfolioError');
                        el.textContent = message;
                        el.style.display = 'block';
                    } else {
                        // Standard Inputs
                        const input = form.querySelector(`[name="${fieldName}"]`) || form.querySelector(
                            `[name="${fieldName}[]"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = input.nextElementSibling; // Assuming .invalid-feedback is next
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.textContent = message;
                            }
                        }
                    }
                });

                // Navigate to the earliest step with an error
                if (stepWithError && stepWithError !== currentStep) {
                    currentStep = stepWithError;
                    updateUI();
                    showToast('danger', 'Errors found on previous steps. Please correct them.');
                } else {
                    showToast('danger', 'Please correct the errors highlighted in red.');
                }
            }

            // --- Event Listeners ---

            // Clear errors on input
            form.addEventListener('input', (e) => {
                if (e.target.matches('input, select, textarea')) {
                    e.target.classList.remove('is-invalid');
                    if (e.target.name === 'skills[]') $id('skillsError').style.display = 'none';
                }
            });

            // Nav Buttons
            nextBtn.addEventListener('click', () => {
                if (validateStep(currentStep)) {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateUI();
                    } else {
                        // On final step, trigger submit
                        form.requestSubmit();
                    }
                }
            });

            prevBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateUI();
                }
            });

            // Portfolio Preview
            portfolioInput.addEventListener('change', function() {
                portfolioPreview.innerHTML = '';
                $id('portfolioError').style.display = 'none';
                $id('serverPortfolioError').style.display = 'none';

                if (this.files) {
                    Array.from(this.files).slice(0, 5).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const div = document.createElement('div');
                            div.innerHTML =
                            `<img src="${e.target.result}" class="preview-img">`;
                            portfolioPreview.appendChild(div);
                        }
                        reader.readAsDataURL(file);
                    });
                }
            });

            // --- MAIN SUBMISSION HANDLER ---
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                // Final validation check
                if (!validateStep(currentStep)) return;

                showLoadingModal();

                const formData = new FormData(form);
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute(
                    'content');
                const actionUrl = form.getAttribute('action');

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    hideLoadingModal();

                    if (response.ok && data.status === 'success') {
                        // Success Logic
                        showSuccessModal();
                        // Set redirect URL from server response
                        successBtn.onclick = () => window.location.href = data.redirect_url;

                    } else if (response.status === 422) {
                        // Validation Error Logic
                        handleServerErrors(data.errors);

                    } else {
                        // Server Error Logic (500 etc)
                        showToast('danger', data.message || 'An unexpected server error occurred.');
                    }

                } catch (error) {
                    hideLoadingModal();
                    console.error('Submission Error:', error);
                    showToast('danger', 'Network error. Please check your connection and try again.');
                }
            });

            // Initialize
            updateUI();
        });
    </script>
</body>

</html>
