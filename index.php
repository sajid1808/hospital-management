<?php include 'components/navbar.php'; ?>

<main>
    <!-- Hero Section -->
    <section style="background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1538108149393-fbbd81895907?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 8rem 0; color: white; text-align: center;">
        <div class="container">
            <h1 style="color: white; font-size: 3.5rem; margin-bottom: 1.5rem; animation: fadeInDown 1s ease;">Your Health is Our Top Priority</h1>
            <p style="color: #e2e8f0; font-size: 1.25rem; max-width: 600px; margin: 0 auto 2.5rem; animation: fadeInUp 1s ease 0.2s both;">Experience world-class healthcare with top-tier medical professionals and state-of-the-art facilities.</p>
            <div style="animation: fadeInUp 1s ease 0.4s both;">
                <a href="appointments.php" class="btn btn-primary" style="margin-right: 1rem; padding: 1rem 2rem; font-size: 1.1rem;">Book Appointment</a>
                <a href="services.php" class="btn" style="background: white; color: var(--primary); padding: 1rem 2rem; font-size: 1.1rem;">Our Services</a>
            </div>
        </div>
    </section>

    <!-- Emergency Contact Section -->
    <section style="background-color: #fef2f2; padding: 4rem 0; border-bottom: 1px solid #fee2e2;">
        <div class="container" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 2rem;">
            <div style="flex: 1; min-width: 300px;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <div style="background: var(--danger); color: white; padding: 1rem; border-radius: 50%;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                    </div>
                    <h2 style="color: var(--danger); margin: 0; font-size: 2rem;">Emergency Cases</h2>
                </div>
                <p style="font-size: 1.1rem; color: #7f1d1d; margin-bottom: 1.5rem;">We provide 24/7 continuous urgent care facilities with ambulance transport and critical care specialists.</p>
                <div style="display: flex; gap: 2rem;">
                    <div>
                        <p style="font-size: 0.9rem; color: #991b1b; font-weight: 600; text-transform: uppercase;">Ambulance</p>
                        <p style="font-size: 1.5rem; font-weight: 700; color: var(--danger);">911</p>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; color: #991b1b; font-weight: 600; text-transform: uppercase;">Hotline</p>
                        <p style="font-size: 1.5rem; font-weight: 700; color: var(--danger);">1-800-MEDICARE</p>
                    </div>
                </div>
            </div>
            <div style="flex: 1; min-width: 300px; text-align: right;">
                <img src="https://images.unsplash.com/photo-1587370560942-ad2a04eabb6d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Ambulance" style="border-radius: var(--radius); box-shadow: var(--shadow-lg); max-width: 100%; height: auto;">
            </div>
        </div>
    </section>

    <!-- Quick Overview -->
    <section style="padding: 5rem 0;">
        <div class="container">
            <h2 class="section-title">Why Choose MediCare?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <!-- Feature 1 -->
                <div style="background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); text-align: center; transition: var(--transition);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="width: 64px; height: 64px; background: #eff6ff; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Expert Doctors</h3>
                    <p style="color: var(--text-muted);">Our team consists of highly skilled and experienced medical professionals dedicated to your health.</p>
                </div>
                <!-- Feature 2 -->
                <div style="background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); text-align: center; transition: var(--transition);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="width: 64px; height: 64px; background: #ecfdf5; color: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16h16V8l-6-6z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="M9 15h6"/></svg>
                    </div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Modern Setup</h3>
                    <p style="color: var(--text-muted);">Equipped with state-of-the-art diagnostic and therapeutic medical equipment.</p>
                </div>
                <!-- Feature 3 -->
                <div style="background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); text-align: center; transition: var(--transition);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="width: 64px; height: 64px; background: #fef2f2; color: var(--danger); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Quality Care</h3>
                    <p style="color: var(--text-muted);">We offer comprehensive healthcare services tailored to meet individual patient needs.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php include 'components/footer.php'; ?>
