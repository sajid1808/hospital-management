<?php 
// Check if submitted successfully
$success = isset($_GET['success']) && $_GET['success'] == 1;
include 'components/navbar.php'; 

// Pre-fill department if passed via URL
$selected_doc = isset($_GET['doctor']) ? htmlspecialchars($_GET['doctor']) : '';
?>

<main style="padding: 4rem 0;">
    <div class="container" style="max-width: 800px;">
        <h1 class="section-title">Book an Appointment</h1>
        
        <?php if($success): ?>
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #047857; padding: 1.5rem; border-radius: var(--radius); margin-bottom: 2rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 1rem; animation: fadeInUp 0.5s ease;">
            <div style="background: #10b981; color: white; border-radius: 50%; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <div>
                <h3 style="margin-bottom: 0.5rem;">Appointment Requested Successfully!</h3>
                <p>We will contact you shortly to confirm your booking.</p>
            </div>
        </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
        <div style="background: #fef2f2; border: 1px solid #ef4444; color: #b91c1c; padding: 1rem; border-radius: var(--radius); margin-bottom: 2rem; text-align: center;">
            There was an error processing your request. Please try again.
        </div>
        <?php endif; ?>

        <div style="background: white; padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-md);">
            <form id="appointmentForm" action="submit_appointment.php" method="POST">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label" for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" class="form-control" placeholder="John" required>
                        <div class="form-error"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Doe" required>
                        <div class="form-error"></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
                        <div class="form-error"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="(555) 000-0000" required>
                        <div class="form-error"></div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label" for="date">Preferred Date *</label>
                        <input type="date" id="date" name="date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        <div class="form-error"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="time">Preferred Time</label>
                        <select id="time" name="time" class="form-control">
                            <option value="Morning (9AM - 12PM)">Morning (9AM - 12PM)</option>
                            <option value="Afternoon (1pm - 5PM)">Afternoon (1pm - 5PM)</option>
                            <option value="Evening (5PM - 8PM)">Evening (5PM - 8PM)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="department">Department / Specialist</label>
                    <select id="department" name="department" class="form-control">
                        <option value="">Select a Department (Optional)</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Neurology">Neurology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Ophthalmology">Ophthalmology</option>
                        <option value="General Surgery">General Surgery</option>
                    </select>
                </div>

                <?php if($selected_doc): ?>
                <div class="form-group">
                    <label class="form-label">Selected Doctor</label>
                    <input type="text" class="form-control" value="<?= $selected_doc ?>" readonly style="background-color: #f1f5f9;">
                    <input type="hidden" name="doctor" value="<?= $selected_doc ?>">
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label" for="message">Additional Notes (Optional)</label>
                    <textarea id="message" name="message" class="form-control" rows="4" placeholder="Briefly describe your symptoms or reason for visit..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">Confirm Appointment Request</button>
            </form>
        </div>
    </div>
</main>

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php include 'components/footer.php'; ?>
