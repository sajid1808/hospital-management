<?php include 'components/navbar.php'; ?>

<main style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Our Expert Doctors</h1>
        <p style="text-align: center; max-width: 600px; margin: 0 auto 3rem; color: var(--text-muted);">Meet our team of highly qualified and experienced medical professionals committed to providing the best healthcare.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2.5rem;">
            <?php
            $doctors = [
                ['name' => 'Dr. Sarah Johnson', 'spec' => 'Cardiologist', 'img' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '15 Years'],
                ['name' => 'Dr. Michael Chen', 'spec' => 'Neurologist', 'img' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '12 Years'],
                ['name' => 'Dr. Emily Williams', 'spec' => 'Pediatrician', 'img' => 'https://images.unsplash.com/photo-1594824436998-df40cc0f8c36?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '10 Years'],
                ['name' => 'Dr. James Wilson', 'spec' => 'Orthopedic Surgeon', 'img' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '18 Years'],
                ['name' => 'Dr. Lisa Anderson', 'spec' => 'Ophthalmologist', 'img' => 'https://images.unsplash.com/photo-1527613426441-4da17471b66d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '8 Years'],
                ['name' => 'Dr. Robert Taylor', 'spec' => 'General Surgeon', 'img' => 'https://images.unsplash.com/photo-1612270154181-e2dd62cda886?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'exp' => '20 Years']
            ];
            foreach($doctors as $d):
            ?>
            <div class="doctor-card" style="background: white; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-md); transition: var(--transition); position: relative; cursor: pointer;">
                <div style="overflow: hidden; height: 320px;">
                    <img src="<?= $d['img'] ?>" alt="<?= $d['name'] ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" class="doc-img">
                </div>
                <div style="padding: 1.5rem; text-align: center; position: relative; background: white; z-index: 2;">
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.25rem; color: #0f172a;"><?= $d['name'] ?></h3>
                    <p style="color: var(--primary); font-weight: 500; font-size: 0.95rem; margin-bottom: 1rem;"><?= $d['spec'] ?></p>
                    <div style="display: flex; justify-content: center; gap: 1rem; margin-bottom: 1.5rem;">
                        <span style="background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.85rem; color: var(--text-muted); font-weight: 500;"><?= $d['exp'] ?> Exp</span>
                    </div>
                    <a href="appointments.php?doctor=<?= urlencode($d['name']) ?>" class="btn btn-primary btn-book" style="width: 100%; opacity: 0; transform: translateY(10px); transition: all 0.3s ease; position: absolute; bottom: 1.5rem; left: 0; width: calc(100% - 3rem); margin: 0 1.5rem;">Book Appointment</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<style>
.doctor-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-lg) !important;
}
.doctor-card:hover .doc-img {
    transform: scale(1.05);
}
.doctor-card:hover .btn-book {
    opacity: 1 !important;
    transform: translateY(0) !important;
}
.doctor-card:hover > div:last-child {
    padding-bottom: 4.5rem !important; /* Make room for the button */
}
.doctor-card > div:last-child {
    transition: padding 0.3s ease;
}
</style>

<?php include 'components/footer.php'; ?>
