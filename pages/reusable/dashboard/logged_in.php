<?php
include '../../api/common/sessions.php';

$is_viewer = false;

if (empty($_SESSION['user'])) {
    if (isset($_GET['mode']) && $_GET['mode'] === 'viewer') {
        $is_viewer = true;
    } else {
        header("Location: {$system}/pages/signin");
        exit;
    }
}

// --- Access matrix based on section ---
$current_section = trim(strval($_SESSION['user']['section'] ?? ''));
$current_fullname = trim(strval($_SESSION['user']['full_name'] ?? ''));

$show_process_design = false;
$show_me_documents   = false;
$show_fmea           = false;
$show_qcp            = false;

if (strcasecmp($current_section, 'PE APQP and Event') === 0) {
    $show_process_design = true;
    // ME Documents, PFMEA, QCP: ❌

} elseif (strcasecmp($current_section, 'PE Initial Process') === 0) {
    $show_process_design = true;
    $show_me_documents   = true;
    // PFMEA, QCP: ❌

} elseif (strcasecmp($current_section, 'PE Final Process') === 0) {
    $show_me_documents = true;
    $show_fmea         = true;
    $show_qcp          = true;
    // Process Design: ❌

} else {
    // IT (and any unrecognised section falls through as full access)
    $show_process_design = true;
    $show_me_documents   = true;
    $show_fmea           = true;
    $show_qcp            = true;
}

if (strcasecmp($current_fullname, 'Seisuke Mizukawa') === 0) {
    $show_process_design = true;
}

// Accounts: visible to all sections (but still gated by role !== 'User' below)
?>

<header class="app-topbar" id="appTopbar" style="background-color: #1565c0;">
    <div class="topbar-inner">

        <!-- Mobile toggle -->
        <button class="topbar-mobile-toggle" type="button" id="topbarMobileToggle"
            aria-controls="topbarMobilePanel" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        <!-- Brand -->
        <a class="topbar-brand"
            href="<?php echo $is_viewer
                        ? $system . '/pages/process_design/?mode=viewer'
                        : $system . '/pages/account_management/';
                    ?>">

            <div class="brand-mark">
                <img src="<?php echo $system . "/static/img/process-design.png" ?>" alt="System Logo" draggable="false">
            </div>

            <div class="brand-text">
                <span class="brand-name d-none d-md-inline-block user-select-none">PD Document Viewer</span>
                <span class="brand-version">FALP Internal System</span>
                <span class="brand-name d-md-none user-select-none">PD Documents</span>
            </div>
        </a>

        <?php if ($is_viewer): ?>
            <span class="badge bg-warning text-dark ms-2 d-flex align-items-center gap-1">
                <i class="fa-solid fa-eye"></i> Viewer Mode
            </span>
        <?php endif; ?>

        <!-- Primary Navigation -->
        <nav class="topbar-nav" aria-label="Primary navigation" id="topbarNav">

            <?php if ($show_process_design): ?>
                <a class="top-nav-item"
                    data-page="process_design"
                    href="<?php echo $system; ?>/pages/process_design<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">

                    <i class="nav-icon"
                        style="--icon: url('<?php echo $system; ?>/static/img/process_design.png');"
                        aria-hidden="true"></i>

                    <span>Process Design</span>
                </a>
            <?php endif; ?>

            <?php if ($show_me_documents): ?>
                <div class="top-nav-dropdown" data-page="osm_system">
                    <a class="top-nav-item top-nav-toggle" href="#" id="meDocumentsDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="nav-icon"
                            style="--icon: url('<?php echo $system; ?>/static/img/me_documents.png');"
                            aria-hidden="true"></i>

                        <span>ME Documents</span>
                        <i class="bi bi-chevron-down nav-chevron"></i>
                    </a>
                    <ul class="dropdown-menu nexus-top-dropdown" aria-labelledby="meDocumentsDropdown">
                        <li>
                            <a class="dropdown-item" data-page="osm_system"
                                href="<?php echo $system; ?>/pages/osm_system<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                                <i class="nav-icon"
                                    style="--icon: url('<?php echo $system; ?>/static/img/me_documents.png');"
                                    aria-hidden="true"></i>

                                <span>ME Document Viewer</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" data-page="subdrawing"
                                href="<?php echo $system; ?>/pages/subdrawing<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                                <i class="nav-icon"
                                    style="--icon: url('<?php echo $system; ?>/static/img/engineering_documents.png');"
                                    aria-hidden="true"></i>
                                Engineering Documents (PL, SD, DCD & SOT)
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($show_fmea): ?>
                <a class="top-nav-item"
                    data-page="fmea"
                    href="<?php echo $system; ?>/pages/fmea<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                    <i class="nav-icon"
                        style="--icon: url('<?php echo $system; ?>/static/img/pfmea_documents.png');"
                        aria-hidden="true"></i>
                    <span>PFMEA Documents</span>
                </a>
            <?php endif; ?>

            <?php if ($show_qcp): ?>
                <a class="top-nav-item"
                    data-page="qcp"
                    href="<?php echo $system; ?>/pages/qcp<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                    <i class="nav-icon"
                        style="--icon: url('<?php echo $system; ?>/static/img/qcp_documents.png');"
                        aria-hidden="true"></i>
                    <span>QCP Documents</span>
                </a>
            <?php endif; ?>

            <?php if (!$is_viewer && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] !== 'User'): ?>
                <a class="top-nav-item"
                    data-page="account_management"
                    href="<?php echo $system; ?>/pages/account_management">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Accounts</span>
                </a>
            <?php endif; ?>

        </nav>

        <!-- Actions -->
        <div class="topbar-actions">

            <?php if (!$is_viewer): ?>
                <?php
                $userInitial = strtoupper(substr($current_fullname !== '' ? $current_fullname : 'U', 0, 1));
                $userRole    = $_SESSION['user']['role'] ?? 'User';
                ?>
                <div class="dropdown topbar-user">
                    <button
                        type="button"
                        class="topbar-user-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <!-- User Avatar -->
                        <div class="user-avatar" id="topbarAvatar">
                            <?= htmlspecialchars($userInitial) ?>
                        </div>

                        <!-- User Details -->
                        <div class="user-details">
                            <span class="user-name">
                                <?= htmlspecialchars($current_fullname !== '' ? $current_fullname : 'User') ?>
                            </span>

                            <span class="user-role">
                                <?= htmlspecialchars($userRole) ?>
                            </span>
                        </div>

                        <i class="bi bi-chevron-down user-chevron"></i>
                    </button>

                    <!-- Dropdown -->
                    <ul class="dropdown-menu dropdown-menu-end nexus-user-dropdown">

                        <!-- My Account -->
                        <li>
                            <a class="dropdown-item" href="<?php echo $system; ?>/pages/my_account/">
                                <i class="bi bi-person"></i>
                                <span>My Account</span>
                            </a>
                        </li>

                        <!-- Toggle Site Theme -->
                        <li>
                            <a class="dropdown-item" href="#" onclick="toggle_theme();">
                                <i class="bi bi-moon-stars"></i>
                                <span>Toggle Site Theme</span>
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Sign Out -->
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="system_logout();">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?php echo $system; ?>/pages/signin" class="topbar-action" data-tooltip="Login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </a>
            <?php endif; ?>

        </div>
    </div>

    <!-- Mobile overlay + panel -->
    <div class="topbar-mobile-overlay" id="topbarMobileOverlay"></div>

    <div class="topbar-mobile-panel" id="topbarMobilePanel">
        <div class="mobile-nav-inner">

            <?php if ($show_process_design): ?>
                <a class="mobile-nav-item" data-page="process_design"
                    href="<?php echo $system; ?>/pages/process_design<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                    Process Design
                </a>
            <?php endif; ?>

            <?php if ($show_me_documents): ?>
                <div class="mobile-nav-subgroup" data-page="osm_system">
                    <div class="mobile-nav-subtitle">
                        <i class="bi bi-folder2-open"></i> ME Documents
                    </div>
                    <a class="mobile-nav-child" data-page="osm_system"
                        href="<?php echo $system; ?>/pages/osm_system<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                        ME Document Viewer
                    </a>
                    <a class="mobile-nav-child" data-page="osm_system_2"
                        href="<?php echo $system; ?>/pages/subdrawing<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                        Engineering Documents
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($show_fmea): ?>
                <a class="mobile-nav-item" data-page="fmea"
                    href="<?php echo $system; ?>/pages/fmea<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                    PFMEA Documents
                </a>
            <?php endif; ?>

            <?php if ($show_qcp): ?>
                <a class="mobile-nav-item" data-page="qcp"
                    href="<?php echo $system; ?>/pages/qcp<?php echo $is_viewer ? '?mode=viewer' : ''; ?>">
                    QCP Documents
                </a>
            <?php endif; ?>

            <?php if (!$is_viewer && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] !== 'User'): ?>
                <a class="mobile-nav-item" data-page="account_management"
                    href="<?php echo $system; ?>/pages/account_management">
                    <i class="fa-solid fa-pen-to-square"></i> Accounts
                </a>
            <?php endif; ?>

            <?php if (!$is_viewer): ?>
                <div class="mobile-nav-section">
                    <div class="mobile-nav-label">Settings</div>
                    <a class="mobile-nav-item" href="#" onclick="toggle_theme();">
                        <i class="bi bi-moon-stars"></i> Toggle Site Theme
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($is_viewer): ?>
                <a class="mobile-nav-item" href="<?php echo $system; ?>/pages/signin">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
            <?php else: ?>
                <button class="mobile-nav-item text-danger" type="button"
                    style="width:100%; border:0; background:transparent; text-align:left;"
                    onclick="system_logout();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            <?php endif; ?>

        </div>
    </div>
</header>

<script>
    const IS_VIEWER_MODE = <?php echo $is_viewer ? 'true' : 'false'; ?>;

    document.addEventListener('DOMContentLoaded', function() {
        // Highlight active top-level items (desktop + mobile)
        document.querySelectorAll('.top-nav-item[data-page], .top-nav-dropdown[data-page], .mobile-nav-item[data-page], .mobile-nav-subgroup[data-page]')
            .forEach(el => {
                el.classList.toggle('active', el.dataset.page === CURRENT_PAGE);
            });

        // Highlight active dropdown children (desktop + mobile)
        document.querySelectorAll('.nexus-top-dropdown .dropdown-item, .mobile-nav-child').forEach(link => {
            if (link.dataset.page === CURRENT_PAGE) {
                link.classList.add('active');
                const parent = link.closest('.top-nav-dropdown') || link.closest('.mobile-nav-subgroup');
                if (parent) {
                    parent.classList.add('active');
                    // style the visible toggle button like Process Design
                    parent.querySelector('.top-nav-toggle')?.classList.add('active');
                }
            }
        });

        // Mobile panel toggle
        const toggleBtn = document.getElementById('topbarMobileToggle');
        const panel = document.getElementById('topbarMobilePanel');
        const overlay = document.getElementById('topbarMobileOverlay');

        function closePanel() {
            panel.classList.remove('is-open');
            overlay.classList.remove('is-visible');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }

        function togglePanel() {
            const isOpen = panel.classList.toggle('is-open');
            overlay.classList.toggle('is-visible', isOpen);
            toggleBtn.setAttribute('aria-expanded', String(isOpen));
        }

        toggleBtn?.addEventListener('click', togglePanel);
        overlay?.addEventListener('click', closePanel);

        // Topbar avatar photo (only exists when not in viewer mode)
        const topbarAvatar = document.getElementById('topbarAvatar');
        if (topbarAvatar) {
            const EMP_MGT_BASE = 'http://172.25.116.188:3000'; // same base as the My Account page

            function showTopbarPhoto(url) {
                const img = new Image();
                img.alt = '';
                img.draggable = false;
                img.onload = function() {
                    topbarAvatar.textContent = '';
                    topbarAvatar.appendChild(img);
                };
                img.src = url; // on failure, the initial letter stays
            }

            let cached = null;
            try {
                cached = sessionStorage.getItem('topbar_avatar_url');
            } catch (e) {}

            if (cached) {
                showTopbarPhoto(cached);
            } else {
                fetch('<?php echo $system; ?>/api/my_account/get_picture.php', {
                        credentials: 'same-origin'
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (!res || !res.found) return;
                        const url = EMP_MGT_BASE + res.data.file_url;
                        try {
                            sessionStorage.setItem('topbar_avatar_url', url);
                        } catch (e) {}
                        showTopbarPhoto(url);
                    })
                    .catch(() => {});
            }
        }
    });

    function system_logout() {
        Swal.fire({
            title: "Logout",
            text: 'Remove credentials and exit?',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Confirm",
            customClass: {
                container: 'blur'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "<?php echo $system; ?>/api/common/logout.php";
            }
        });
    }
</script>