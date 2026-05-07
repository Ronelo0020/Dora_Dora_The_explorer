<?php $this->extend('theme/admin/template') ?>
<?= $this->section('content') ?>
<style>
    /* 1. Header Switcher - Ginagamit ang variables mula sa Master CSS */
    .ds-switcher-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--white);
        padding: 14px 18px;
        border-radius: var(--r);
        margin-bottom: 18px;
        border: .5px solid var(--border);
        box-shadow: var(--shadow-sm);
    }
    
    /* Ginamit ang style ng .ds-input mo para sa dropdown */
    .ds-view-selector {
        height: 36px;
        border-radius: var(--r-sm);
        border: .5px solid var(--border-input);
        background: #f8fafc;
        padding: 0 10px;
        font-family: var(--font);
        font-size: 12px;
        font-weight: 600;
        color: var(--ink);
        cursor: pointer;
        outline: none;
    }
    .ds-view-selector:focus {
        border-color: var(--c-blue);
        background: var(--white);
    }

    /* 2. Section Animation */
    .stat-section {
        display: none; /* Default hidden */
        animation: dsFadeIn 0.3s var(--ease) forwards;
    }
    
    .stat-section.active {
        display: block;
    }

    @keyframes dsFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Siguraduhin na hindi mag-break ang layout sa mobile */
    @media(max-width: 768px) {
        .ds-switcher-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        .ds-view-selector { width: 100%; }
    }
</style>

<?php
    // Determine greeting based on time of day
    $hour = (int) date('G');
    if ($hour < 12) $greeting = 'Good morning';
    elseif ($hour < 17) $greeting = 'Good afternoon';
    else $greeting = 'Good evening';
    $userName = session()->get('name') ?? session()->get('username') ?? 'Admin';
?>

<style>
    /* Welcome Banner */
    .ds-welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #0d9488 100%);
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .ds-welcome-banner::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .ds-welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -30px; right: 60px;
        width: 120px; height: 120px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .ds-welcome-greeting {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .ds-welcome-sub {
        font-size: 13px;
        color: rgba(255,255,255,0.7);
        font-weight: 400;
    }
    .ds-welcome-date {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: rgba(255,255,255,0.85);
        margin-top: 14px;
    }
</style>

<div class="bmis-content">

    <!-- Welcome Banner -->
    <div class="ds-welcome-banner">
        <div class="ds-welcome-greeting"><?= $greeting ?>, <?= esc($userName) ?> 👋</div>
        <div class="ds-welcome-sub">Here's what's happening in your barangay today.</div>
        <div class="ds-welcome-date">
            <i class="fas fa-calendar-alt"></i> <?= date('l, F d, Y') ?>
        </div>
    </div>

    <div class="ds-grid-4">
        <div class="ds-stat">
            <div class="ds-stat-stripe str-blue"></div>
            <div class="ds-stat-top">
                <div class="ds-stat-icon ic-blue"><i class="fas fa-users"></i></div>
                <span class="ds-stat-trend t-up"><i class="fas fa-arrow-up" style="font-size:8px"></i> Active</span>
            </div>
            <div class="ds-stat-num"><?= $totalResidents ?? 0 ?></div>
            <div class="ds-stat-label">Total Residents</div>
            <a href="<?= base_url('resident') ?>" class="ds-stat-footer ft-blue">
                <i class="fas fa-arrow-right"></i> Manage Residents
            </a>
        </div>

        <div class="ds-stat">
            <div class="ds-stat-stripe str-teal"></div>
            <div class="ds-stat-top">
                <div class="ds-stat-icon ic-teal"><i class="fas fa-home"></i></div>
                <span class="ds-stat-trend t-up"><i class="fas fa-check-circle" style="font-size:8px"></i> Tracked</span>
            </div>
            <div class="ds-stat-num"><?= $totalHouseholds ?? 0 ?></div>
            <div class="ds-stat-label">Households</div>
            <a href="<?= base_url('households') ?>" class="ds-stat-footer ft-teal">
                <i class="fas fa-arrow-right"></i> View Households
            </a>
        </div>

        <div class="ds-stat">
            <div class="ds-stat-stripe str-violet"></div>
            <div class="ds-stat-top">
                <div class="ds-stat-icon ic-violet"><i class="fas fa-file-invoice"></i></div>
                <span class="ds-stat-trend t-up"><i class="fas fa-plus" style="font-size:8px"></i> <?= $dailyCerts ?? 0 ?> today</span>
            </div>
            <div class="ds-stat-num"><?= $pendingCerts ?? 0 ?></div>
            <div class="ds-stat-label">Certificates</div>
            <a href="<?= base_url('certificate') ?>" class="ds-stat-footer ft-violet">
                <i class="fas fa-arrow-right"></i> View Certificates
            </a>
        </div>

        <div class="ds-stat">
            <div class="ds-stat-stripe str-rose"></div>
            <div class="ds-stat-top">
                <div class="ds-stat-icon ic-rose"><i class="fas fa-exclamation-triangle"></i></div>
                <?php if (($blotterCount ?? 0) > 0): ?>
                    <span class="ds-stat-trend t-down"><i class="fas fa-exclamation" style="font-size:8px"></i> <?= $blotterCount ?> open</span>
                <?php else: ?>
                    <span class="ds-stat-trend t-up"><i class="fas fa-check" style="font-size:8px"></i> Clear</span>
                <?php endif; ?>
            </div>
            <div class="ds-stat-num"><?= $blotterCount ?? 0 ?></div>
            <div class="ds-stat-label">Blotter Cases</div>
            <a href="<?= base_url('blotter') ?>" class="ds-stat-footer ft-rose">
                <i class="fas fa-arrow-right"></i> View Records
            </a>
        </div>
    </div>

    <div class="ds-switcher-header">
        <div style="font-weight: 700; color: var(--ink); font-size: 13px;">
            <i class="fas fa-th-large" style="color: var(--c-blue); margin-right: 6px;"></i> DEMOGRAPHIC OVERVIEW
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 10px; color: var(--ink-soft); font-weight: 700;">SWITCH VIEW:</span>
            <select id="viewSelector" class="ds-view-selector">
                <option value="section-cases">Case Statistics</option>
                <option value="section-population">Population Breakdown</option>
                <option value="section-users">User & Gender Stats</option>
            </select>
        </div>
    </div>

    <div id="dynamic-sections">
        <div id="section-cases" class="stat-section active">
            <div class="ds-grid-4">
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-amber"><i class="fas fa-folder-open"></i></div>
                    <div><div class="ds-mini-num"><?= $openCases ?? 0 ?></div><div class="ds-mini-label">Open Cases</div></div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-blue"><i class="fas fa-gavel"></i></div>
                    <div><div class="ds-mini-num"><?= $hearingsToday ?? 0 ?></div><div class="ds-mini-label">Hearings Today</div></div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-teal"><i class="fas fa-check-circle"></i></div>
                    <div><div class="ds-mini-num"><?= $settledThisMonth ?? 0 ?></div><div class="ds-mini-label">Settled (Month)</div></div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-rose"><i class="fas fa-file-alt"></i></div>
                    <div><div class="ds-mini-num"><?= $blotterCount ?? 0 ?></div><div class="ds-mini-label">Total Cases</div></div>
                </div>
            </div>
        </div>

        <div id="section-population" class="stat-section">
            <div class="ds-grid-4">
                <?php
                $pop = max(1, $totalResidents ?? 1);
                $popCards = [
                    ['icon'=>'fa-vote-yea','cls'=>'ic-blue','val'=>$totalVoters??0,'label'=>'Voters','pct'=>round((($totalVoters??0)/$pop)*100),'bar'=>'var(--c-blue)'],
                    ['icon'=>'fa-wheelchair','cls'=>'ic-violet','val'=>$totalPwd??0,'label'=>'PWDs','pct'=>round((($totalPwd??0)/$pop)*100),'bar'=>'var(--c-violet)'],
                    ['icon'=>'fa-user-clock','cls'=>'ic-teal','val'=>$totalSenior??0,'label'=>'Seniors','pct'=>round((($totalSenior??0)/$pop)*100),'bar'=>'var(--c-teal)'],
                    ['icon'=>'fa-chart-line','cls'=>'ic-amber','val'=>$avgPerHousehold??0,'label'=>'Avg/HH','pct'=>60,'bar'=>'var(--c-amber)'],
                ];
                foreach ($popCards as $pc): ?>
                <div class="ds-mini">
                    <div class="ds-mini-icon <?= $pc['cls'] ?>"><i class="fas <?= $pc['icon'] ?>"></i></div>
                    <div class="ds-progress-wrap">
                        <div class="ds-progress-top">
                            <span class="ds-mini-label"><?= $pc['label'] ?></span>
                            <span class="ds-mini-num" style="font-size:16px"><?= $pc['val'] ?></span>
                        </div>
                        <div class="ds-progress-bar-track">
                            <div class="ds-progress-bar-fill" style="width:<?= $pc['pct'] ?>%;background:<?= $pc['bar'] ?>"></div>
                        </div>
                        <div class="ds-progress-sub"><?= $pc['pct'] ?>% of population</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="section-users" class="stat-section">
            <div class="ds-grid-4">
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-rose"><i class="fas fa-user-shield"></i></div>
                    <div><div class="ds-mini-num"><?= $totalAdmins ?? 0 ?></div><div class="ds-mini-label">Admins</div></div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-blue" style="background:var(--bg);color:var(--ink-muted)"><i class="fas fa-user-tie"></i></div>
                    <div><div class="ds-mini-num"><?= $totalStaff ?? 0 ?></div><div class="ds-mini-label">Staff</div></div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-blue"><i class="fas fa-male"></i></div>
                    <div class="ds-progress-wrap">
                        <div class="ds-progress-top">
                            <span class="ds-mini-label">Male</span>
                            <span class="ds-mini-num" style="font-size:16px"><?= $totalMale ?? 0 ?></span>
                        </div>
                        <div class="ds-progress-bar-track">
                            <div class="ds-progress-bar-fill" style="width:<?= $pop>0?round((($totalMale??0)/$pop)*100):0 ?>%;background:var(--c-blue)"></div>
                        </div>
                    </div>
                </div>
                <div class="ds-mini">
                    <div class="ds-mini-icon ic-rose"><i class="fas fa-female"></i></div>
                    <div class="ds-progress-wrap">
                        <div class="ds-progress-top">
                            <span class="ds-mini-label">Female</span>
                            <span class="ds-mini-num" style="font-size:16px"><?= $totalFemale ?? 0 ?></span>
                        </div>
                        <div class="ds-progress-bar-track">
                            <div class="ds-progress-bar-fill" style="width:<?= $pop>0?round((($totalFemale??0)/$pop)*100):0 ?>%;background:var(--c-rose)"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ds-section-label">Analytics Breakdown</div>
    <div class="ds-grid-3">
        <div class="ds-card">
            <div class="ds-card-head"><div class="ds-card-title"><i class="fas fa-venus-mars"></i> Gender</div></div>
            <div class="ds-card-body"><canvas id="genderChart" style="height:180px"></canvas></div>
        </div>
        <div class="ds-card">
            <div class="ds-card-head"><div class="ds-card-title"><i class="fas fa-chart-bar"></i> Purok Pop.</div></div>
            <div class="ds-card-body"><canvas id="purokChart" style="height:180px"></canvas></div>
        </div>
        <div class="ds-card">
            <div class="ds-card-head"><div class="ds-card-title"><i class="fas fa-heart"></i> Civil Status</div></div>
            <div class="ds-card-body"><canvas id="civilStatusChart" style="height:180px"></canvas></div>
        </div>
    </div>

    <div class="ds-grid-activity">
        <div class="ds-card">
            <div class="ds-card-head">
                <div class="ds-card-title"><i class="fas fa-history"></i> Recent Logs</div>
                <a href="<?= base_url('logs') ?>" style="font-size:11px; color:var(--c-blue); text-decoration:none; font-weight:700;">View All</a>
            </div>
            <div class="ds-card-body">
                <div class="ds-activity-feed">
                    <?php if (empty($recentLogs)): ?>
                        <div style="text-align:center;padding:20px;color:var(--ink-soft)">No logs available</div>
                    <?php else: foreach ($recentLogs as $log): ?>
                        <div class="ds-activity-item">
                            <div class="ds-activity-icon ds-ai-view"><i class="fas fa-dot-circle"></i></div>
                            <div>
                                <div class="ds-activity-action"><?= esc($log['ACTION']) ?></div>
                                <div class="ds-activity-meta">by <strong><?= esc($log['USER_NAME'] ?? 'System') ?></strong></div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <div class="ds-card">
            <div class="ds-card-head">
                <div class="ds-card-title"><i class="fas fa-bolt"></i> Quick Actions</div>
            </div>
            <div class="ds-card-body">
                <div class="ds-quick-grid">
                    <a href="<?= base_url('resident/create') ?>" class="ds-quick-btn qb-blue"><i class="fas fa-user-plus"></i> Add Res.</a>
                    <a href="<?= base_url('resident') ?>" class="ds-quick-btn qb-teal"><i class="fas fa-users"></i> List</a>
                    <a href="<?= base_url('households') ?>" class="ds-quick-btn qb-slate"><i class="fas fa-home"></i> HH</a>
                    <a href="<?= base_url('certificate/create') ?>" class="ds-quick-btn qb-violet"><i class="fas fa-file-alt"></i> Certs</a>
                    <a href="<?= base_url('admin/users/create') ?>" class="ds-quick-btn qb-amber"><i class="fas fa-users-cog"></i> Users</a>
                    <a href="<?= base_url('blotter/create') ?>" class="ds-quick-btn qb-rose"><i class="fas fa-gavel"></i> Blotter</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selector = document.getElementById('viewSelector');
    const sections = document.querySelectorAll('.stat-section');

    selector.addEventListener('change', function() {
        const target = this.value;
        sections.forEach(s => {
            s.classList.remove('active');
            if (s.id === target) s.classList.add('active');
        });
    });
});

const DASHBOARD_DATA = {
    baseUrl: "<?= base_url() ?>",
    csrfTokenName: "<?= csrf_token() ?>",
    csrfTokenValue: "<?= csrf_hash() ?>",
    gender: { male: <?= (int)($totalMale??0) ?>, female: <?= (int)($totalFemale??0) ?> },
    purokLabels: <?= json_encode(array_column($purokCounts ?? [], 'sitio')) ?>,
    purokValues: <?= json_encode(array_column($purokCounts ?? [], 'count')) ?>,
    civilLabels: <?= json_encode(array_column($civilStatusData ?? [], 'civil_status')) ?>,
    civilValues: <?= json_encode(array_column($civilStatusData ?? [], 'count')) ?>
};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="<?= base_url('js/dashboard/admin.js') ?>"></script>

<?= $this->endSection() ?>