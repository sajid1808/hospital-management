<?php
$file = 'data/appointments.json';
$appointments = [];

if (file_exists($file)) {
    $json = file_get_contents($file);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $appointments = array_reverse($decoded); // Show newest first
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediCare</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background-color: #f1f5f9; }
        .admin-sidebar { width: 250px; background: #0f172a; color: white; min-height: 100vh; position: fixed; left: 0; top: 0; padding: 2rem 1rem; }
        .admin-main { margin-left: 250px; padding: 2rem; width: calc(100% - 250px); }
        .table-container { background: white; border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; margin-top: 2rem; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 1rem 1.5rem; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #475569; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8fafc; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.85rem; font-weight: 500; }
        .badge-pending { background: #fef3c7; color: #d97706; }
        @media (max-width: 768px) {
            .admin-sidebar { width: 100%; height: auto; position: relative; min-height: auto; }
            .admin-main { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem; padding-left: 1rem;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
        MediCare
    </div>
    <ul style="display: flex; flex-direction: column; gap: 0.5rem;">
        <li><a href="admin.php" style="display: block; padding: 0.75rem 1rem; background: rgba(255,255,255,0.1); border-radius: var(--radius); color: white;">Appointments</a></li>
        <li><a href="index.php" style="display: block; padding: 0.75rem 1rem; color: #94a3b8; border-radius: var(--radius);">Back to Site</a></li>
    </ul>
</div>

<div class="admin-main">
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #0f172a;">Appointments Dashboard</h1>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 40px; height: 40px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">A</div>
            <span style="font-weight: 500; color: #0f172a;">Admin User</span>
        </div>
    </header>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        <div style="background: white; padding: 1.5rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border-left: 4px solid var(--primary);">
            <h3 style="color: #64748b; font-size: 1rem; margin-bottom: 0.5rem;">Total Appointments</h3>
            <p style="font-size: 2rem; font-weight: 700; color: #0f172a;"><?= count($appointments) ?></p>
        </div>
    </div>

    <div class="table-container">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0;">
            <h2 style="font-size: 1.25rem; font-weight: 600; color: #0f172a;">Recent Requests</h2>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Date Submitted</th>
                        <th>Patient Name</th>
                        <th>Contact</th>
                        <th>Preferred DateTime</th>
                        <th>Department/Doctor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($appointments)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b; padding: 3rem;">No appointments found.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($appointments as $apt): ?>
                        <tr>
                            <td style="color: #64748b; font-size: 0.9rem;"><?= date('M d, Y h:i A', strtotime($apt['submitted_at'])) ?></td>
                            <td style="font-weight: 500; color: #0f172a;"><?= htmlspecialchars($apt['firstName'] . ' ' . $apt['lastName']) ?></td>
                            <td>
                                <div><?= htmlspecialchars($apt['email']) ?></div>
                                <div style="color: #64748b; font-size: 0.85rem;"><?= htmlspecialchars($apt['phone']) ?></div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($apt['date']) ?></div>
                                <div style="color: #64748b; font-size: 0.85rem;"><?= htmlspecialchars($apt['time']) ?></div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($apt['department'] ? $apt['department'] : 'General') ?></div>
                                <?php if(!empty($apt['doctor'])): ?>
                                <div style="color: #64748b; font-size: 0.85rem;">Dr. <?= htmlspecialchars($apt['doctor']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-pending"><?= htmlspecialchars($apt['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
