<?php include 'components/navbar.php'; ?>

<main style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Our Medical Services</h1>
        <p style="text-align: center; max-width: 600px; margin: 0 auto 3rem; color: var(--text-muted);">We provide a wide range of specialized medical services ensuring comprehensive care under one roof.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem;">
            <?php
            $services = [
                ['icon' => '❤️', 'title' => 'Cardiology', 'desc' => 'State-of-the-art cardiovascular care including diagnostics, interventional procedures, and rehab.'],
                ['icon' => '🧠', 'title' => 'Neurology', 'desc' => 'Expert evaluation and management of neurological disorders with advanced imaging.'],
                ['icon' => '👶', 'title' => 'Pediatrics', 'desc' => 'Compassionate care for infants, children, and adolescents focusing on growth and development.'],
                ['icon' => '🦴', 'title' => 'Orthopedics', 'desc' => 'Comprehensive treatment for musculoskeletal injuries and joint replacement surgeries.'],
                ['icon' => '👁️', 'title' => 'Ophthalmology', 'desc' => 'Complete eye care services from routine checkups to complex corrective surgeries.'],
                ['icon' => '🦷', 'title' => 'Dentistry', 'desc' => 'Full range of dental services including preventive, restorative, and cosmetic dentistry.']
            ];
            foreach($services as $s):
            ?>
            <div style="background: white; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-md); transition: var(--transition); display: flex; padding: 2rem; gap: 1.5rem; align-items: flex-start;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';">
                <div style="font-size: 3rem; background: #f1f5f9; padding: 1rem; border-radius: 1rem; line-height: 1;">
                    <?= $s['icon'] ?>
                </div>
                <div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?= $s['title'] ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5;"><?= $s['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'components/footer.php'; ?>
