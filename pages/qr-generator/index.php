<?php

// constants
include '../../api/common/system_consts.php';
// connections, misc stuff for render
include '../../api/common/db_connection_finex.php';
// include '../../api/common/sessions.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Systems | QR Generator</title>
    <link rel="icon" href="<?php echo $system; ?>/static/img/process-design.png" type="image/x-icon">
    <?php
    include '../../api/common/imports.php';
    load_css_import();
    ?>
</head>


<body>
    <div class="d-flex flex-column" style="min-height: 100vh;">
       

        <div class="system-wrapper p-1 bg-white">
            <div class="wrapper-card m-0 p-1 w-100 flex-grow-1 rounded position-relative">
                <?php include 'main.php'; ?>
            </div>
        </div>

        <?php include '../reusable/footer/footer.php'; ?>
    </div>
    <?php
    load_js_import();
    ?>
    <!-- <?php // include '../../modals/detailed_audit/add_account.php'; 
            ?>
     <?php // include '../../modals/detailed_audit/update_account.php'; 
        ?> -->

    <script>
        const SYSTEM_NAME = `<?php echo $system; ?>`.replace('/', '');
        const CURRENT_PAGE = 'qr-generator';
        const APEX_CHARTS = [];
        var TOAST = null;

        <?php include '../../static/js/theme_configuration.js'; ?>

        <?php include '../../static/js/apexchart_theme_switcher.js'; ?>

        // sparkle
        document.addEventListener('DOMContentLoaded', function() {

            set_theme();

            applyApexTheme();

            <?php include '../../static/js/datatable_button_initialize.js'; ?>

            <?php include '../../static/js/forms_validation.js'; ?>

            <?php include '../../static/js/modal_open_animation.js'; ?>

            <?php include '../../static/js/popovers.js'; ?>

            <?php include '../../static/js/swal_toast_notification.js'; ?>

        });
    </script>
</body>

</html>