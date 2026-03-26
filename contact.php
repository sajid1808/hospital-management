<?php include 'components/navbar.php'; ?>

<main style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Get In Touch</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem;">
            <!-- Contact Info -->
            <div style="background: white; padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-md);">
                <h3 style="font-size: 1.5rem; margin-bottom: 2.5rem;">Contact Information</h3>
                
                <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem; align-items: flex-start;">
                    <div style="color: var(--primary); background: #eff6ff; padding: 1rem; border-radius: 50%;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem; color: #0f172a;">Our Location</h4>
                        <p style="color: var(--text-muted);">123 Health Avenue<br>Medical District, NY 10001</p>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem; align-items: flex-start;">
                    <div style="color: var(--primary); background: #eff6ff; padding: 1rem; border-radius: 50%;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem; color: #0f172a;">Phone Number</h4>
                        <p style="color: var(--text-muted);">General: (555) 123-4567<br>Emergency: 911</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                    <div style="color: var(--primary); background: #eff6ff; padding: 1rem; border-radius: 50%;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem; color: #0f172a;">Email Address</h4>
                        <p style="color: var(--text-muted);">info@medicare.com<br>support@medicare.com</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form Area -->
            <div style="background: white; padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-md);">
                <h3 style="font-size: 1.5rem; margin-bottom: 2rem;">Send Us A Message</h3>
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Message sent successfully!');">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="4" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'components/footer.php'; ?>
