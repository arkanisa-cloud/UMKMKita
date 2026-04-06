<div id="sidebar" class="active">
    <div class="sidebar wrapper active shadow-sm">
        <div class="sidebar-header">
            <div class="sidebar-brand">UMKMKita</div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item">
                    <a href="<?= site_url('dashboard'); ?>" class="sidebar-link">
                        <i class="bi bi-person-gridd-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <?php if ($this->ion_auth->in_group('member')): ?>
                    <li class="sidebar-item">
                        <a href="<?= site_url('umkm_profile'); ?>" class="sidebar-link">
                            <i class="bi bi-badge-fill"></i>
                            <span>UMKM Profile</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="<?= site_url('loan'); ?>" class="sidebar-link">
                            <i class="bi bi-cash-stack"></i>
                            <span>Loans</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="sidebar-footer border-top d-flex">
            <button class="sidebar-toggler" type="button"></button>
        </div>
    </div>
</div>