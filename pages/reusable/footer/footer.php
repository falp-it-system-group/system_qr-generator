<?php

/**
 * Nexus footer
 * Include inside the page wrapper, after .system-wrapper:
 *   <?php include '../reusable/dashboard/footer.php'; ?>
 */


/**
 * Resolve the client's IP address (proxy / load-balancer aware).
 */
if (!function_exists('nexus_get_client_ip')) {
    function nexus_get_client_ip(): string
    {
        $candidates = [
            $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
            $_SERVER['HTTP_X_FORWARDED_FOR']  ?? '',
            $_SERVER['HTTP_X_REAL_IP']        ?? '',
            $_SERVER['REMOTE_ADDR']           ?? '',
        ];

        foreach ($candidates as $raw) {
            // X-Forwarded-For can be a comma-separated chain; first = original client
            $ip = trim(explode(',', strval($raw))[0]);
            if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip === '::1' ? '127.0.0.1' : $ip;
            }
        }
        return 'Unknown';
    }
}

// Store in session (refreshed each load)
$_SESSION['client_ip'] = nexus_get_client_ip();
$footer_ip = htmlspecialchars($_SESSION['client_ip'], ENT_QUOTES, 'UTF-8');
?>
<footer class="nexus-footer mt-auto">
    <div class="nexus-footer-inner" style="pointer-events:none;">

        <div class="nexus-footer-start">
            <span class="nexus-footer-name">FALP Documents &copy; 2026</span>

            <span class="nexus-footer-credit">
                Developed by <strong>ED-MSE</strong>
            </span>
            &middot;
            <span class="nexus-footer-credit">
                V. Comia
            </span>
        </div>

        <div class="nexus-footer-end">
            <span class="nexus-footer-version">Version <strong>1.0.0</strong></span>
            <span class="nexus-footer-ip">
                IP Address: <strong><?php echo $footer_ip; ?></strong>
            </span>
        </div>

    </div>
</footer>