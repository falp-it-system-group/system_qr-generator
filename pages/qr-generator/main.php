<?php
// Each system's logo is <system name>.png inside this folder (under your static/img).
$qrLogoDir = 'system_image';
?>


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="user-select-none">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="d-flex align-items-center text-left fw-bold mb-0">
                        <img
                            src="<?php echo $system; ?>/static/img/system-qr-logo.png"
                            alt="System QR Generator Logo"
                            class="system-qr-logo me-2">
                        System QR Generator
                    </h4>
                </div>
                <div class="nexus-alert nexus-alert-primary p-0 d-flex align-items-center m-0 mb-2 mt-2">
                    <i class="bi bi-info-circle nexus-alert-icon"></i>
                    <div class="nexus-alert-content">
                        <span class="text-muted">&nbsp;&nbsp;&nbsp;This table lists all registered systems. Select one or more systems,
                            then click Generate QR to create a QR card for each selected system.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid qrg">
    <div class="row">
        <div class="col-12 p-0 px-1">
            <div class="px-2 user-select-none" style="cursor: pointer; font-size: 0.80rem;">
                <table id="qr_generator_table" class="table table-hover text-nowrap mt-2 mb-2">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:40px;"><input type="checkbox" class="form-check-input qr-all" title="Select all shown"></th>
                            <th>No.</th>
                            <th>System Name</th>
                            <th>Category</th>
                            <th>Department</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody class="text-nowrap" style="vertical-align: middle;"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-qrcode me-2"></i>Generated QR Codes <span id="qrModalCount" class="badge bg-light text-primary ms-1"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="qrGrid" class="d-flex flex-wrap justify-content-center gap-3"></div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" id="qrDownloadAll" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-download me-1"></i> Download all
                </button>
                <button type="button" id="qrPrint" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-print me-1"></i> Print
                </button>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', function() {

        const API = '<?php echo $system; ?>/api/qr-generator';
        const LOGO_DIR = '<?php echo $system; ?>/static/img/<?php echo $qrLogoDir; ?>/';
        const LOGO_BG = false; // true = white box behind the logo (safer scanning)
        const logoUrl = sys => LOGO_DIR + encodeURIComponent(String(sys.web_name).trim()) + '.png';
        const FONT = 'Mona Sans, sans-serif';
        const W = 640,
            H = 890,
            BLUE = '#1a5fa8';

        let system_table = null;

        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));

        // ── table (DataTables: built-in search, column filters, multi-select) ────

        function qrCalcScrollY() {
            return Math.max(300, Math.floor(window.innerHeight - 330)) + 'px';
        }

        function qrApplyScrollY() {
            if (!system_table) return;
            const h = qrCalcScrollY();
            $('#qr_generator_table').closest('.dt-container, .dataTables_wrapper')
                .find('.dt-scroll-body, .dataTables_scrollBody')
                .css({
                    height: h,
                    maxHeight: h
                });
            system_table.columns.adjust();
        }

        function initSystemTable() {
            system_table = $('#qr_generator_table').DataTable({
                responsive: false,
                scrollX: true,
                scrollY: qrCalcScrollY(),
                scrollCollapse: false,
                pageLength: 25,
                search: {
                    smart: false
                },
                ajax: {
                    url: API + '/get_systems.php',
                    type: 'GET',
                    dataSrc: json => Array.isArray(json) ? json : (json?.data ?? [])
                },
                rowId: 'id',
                select: {
                    style: 'multi' // click rows to select / unselect several systems
                },
                order: [
                    [2, 'asc']
                ],
                drawCallback: function() {
                    qrApplyScrollY();
                },
                layout: {
                    topStart: {
                        buttons: {
                            buttons: [{
                                    extend: 'selected',
                                    text: '<i class="fa-solid fa-qrcode me-1"></i>Generate QR',
                                    className: 'btn-primary',
                                    action: function(e, dt) {
                                        generateQr(dt.rows({
                                            selected: true
                                        }).data().toArray());
                                    }
                                },
                                {
                                    text: '<i class="fa-solid fa-check-double me-1"></i>Select All',
                                    className: 'btn-outline-secondary',
                                    action: function(e, dt) {
                                        dt.rows({
                                            search: 'applied'
                                        }).select();
                                    }
                                },
                                {
                                    extend: 'selectNone',
                                    text: '<i class="fa-solid fa-xmark me-1"></i>Clear',
                                    className: 'btn-outline-secondary'
                                }
                            ]
                        }
                    },
                    bottomStart: ['pageLength']
                },
                columns: [{
                        data: null,
                        orderable: false,
                        defaultContent: '<input type="checkbox" class="form-check-input qr-chk">'
                    },
                    {
                        data: null,
                        orderable: false,
                        render: (d, t, r, meta) => meta.row + 1
                    },
                    {
                        data: 'web_name',
                        render: (d, t) => t === 'display' ? `<span class="fw-semibold">${esc(d)}</span>` : d
                    },
                    {
                        data: 'category',
                        defaultContent: '',
                        render: (d, t) => (t === 'display' && d) ? `<span class="qrg-chip">${esc(d)}</span>` : (d ?? '')
                    },
                    {
                        data: 'department',
                        defaultContent: ''
                    },
                    {
                        data: 'system_link',
                        render: (d, t) => t === 'display' ? `<span class="qrg-link" title="${esc(d)}">${esc(d)}</span>` : d
                    }
                ],
                columnDefs: [{
                        targets: [0, 1],
                        className: 'text-center'
                    },
                    {
                        targets: [2, 3, 4],
                        columnControl: [
                            ['searchList']
                        ]
                    }
                ]
            });

            // checkbox column <-> row selection
            const syncChecks = () => {
                system_table.rows().every(function() {
                    $(this.node()).find('.qr-chk').prop('checked', this.selected());
                });
                const shownRows = system_table.rows({
                    search: 'applied'
                });
                const total = shownRows.count();
                $('.qr-all').prop('checked', total > 0 && system_table.rows({
                    search: 'applied',
                    selected: true
                }).count() === total);
            };
            system_table.on('select deselect draw', syncChecks);
            $(document).off('change.qrall').on('change.qrall', '.qr-all', function() {
                const rows = system_table.rows({
                    search: 'applied'
                });
                this.checked ? rows.select() : rows.deselect();
            });

            $(window).off('resize.qr orientationchange.qr').on('resize.qr orientationchange.qr', function() {
                clearTimeout(window.qrResizeTimer);
                window.qrResizeTimer = setTimeout(qrApplyScrollY, 150);
            });
            setTimeout(qrApplyScrollY, 0);
        }

        // ── card drawing ─────────────────────────────────────────────────────────

        function loadImg(src) {
            return new Promise(res => {
                const img = new Image();
                img.onload = () => res(img);
                img.onerror = () => res(null);
                img.src = src;
            });
        }

        function rr(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.arcTo(x + w, y, x + w, y + h, r);
            ctx.arcTo(x + w, y + h, x, y + h, r);
            ctx.arcTo(x, y + h, x, y, r);
            ctx.arcTo(x, y, x + w, y, r);
            ctx.closePath();
        }

        function drawName(ctx, name) {
            ctx.fillStyle = '#fff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.font = `500 22px ${FONT}`;
            ctx.globalAlpha = .7;
            ctx.fillText('SYSTEM QR', W / 2, 60);
            ctx.globalAlpha = 1;

            const maxW = 560;
            let size = 52;
            const font = s => `700 ${s}px ${FONT}`;
            ctx.font = font(size);
            while (ctx.measureText(name).width > maxW && size > 30) {
                size -= 2;
                ctx.font = font(size);
            }
            if (ctx.measureText(name).width <= maxW) {
                ctx.fillText(name, W / 2, 140);
            } else {
                let l1 = '',
                    l2 = '';
                name.split(' ').forEach(w => {
                    if (!l2 && ctx.measureText((l1 + ' ' + w).trim()).width <= maxW) l1 = (l1 + ' ' + w).trim();
                    else l2 = (l2 + ' ' + w).trim();
                });
                ctx.fillText(l1, W / 2, 120);
                ctx.fillText(l2, W / 2, 170);
            }
        }

        async function drawCard(canvas, sys) {
            // same-origin logo named after the system; no logo is drawn if the file is missing
            const logoImg = await loadImg(logoUrl(sys));
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, W, H);
            ctx.fillStyle = '#fff';
            rr(ctx, 0, 0, W, H, 40);
            ctx.fill();

            ctx.save();
            rr(ctx, 0, 0, W, H, 40);
            ctx.clip();
            ctx.fillStyle = BLUE;
            ctx.fillRect(0, 0, W, 240);
            ctx.fillStyle = 'rgba(255,255,255,.08)';
            for (let y = 25; y < 240; y += 50)
                for (let x = 25; x < W; x += 50) {
                    ctx.beginPath();
                    ctx.arc(x, y, 6, 0, 7);
                    ctx.fill();
                }
            ctx.restore();

            drawName(ctx, sys.web_name);

            const fx = 30,
                fy = 280,
                fs = 580;
            ctx.fillStyle = '#fff';
            rr(ctx, fx, fy, fs, fs, 28);
            ctx.fill();
            ctx.lineWidth = 3;
            ctx.strokeStyle = '#b9d4f0';
            rr(ctx, fx, fy, fs, fs, 28);
            ctx.stroke();

            // QR comes through qr_proxy.php so the canvas stays exportable
            const qrImg = await loadImg(API + '/qr_proxy.php?value=' + encodeURIComponent(sys.system_link));
            if (!qrImg) {
                ctx.fillStyle = '#b91c1c';
                ctx.font = `600 24px ${FONT}`;
                ctx.fillText('QR service unreachable', W / 2, fy + fs / 2);
                return;
            }
            const pad = 20;
            ctx.imageSmoothingEnabled = false;
            ctx.drawImage(qrImg, fx + pad, fy + pad, fs - pad * 2, fs - pad * 2);
            ctx.imageSmoothingEnabled = true;

            if (logoImg) {
                const k = Math.min(fs * 0.26 / logoImg.width, fs * 0.18 / logoImg.height);
                const lw = logoImg.width * k,
                    lh = logoImg.height * k;
                const cx = fx + fs / 2,
                    cy = fy + fs / 2;
                if (LOGO_BG) { // white box behind the logo; set LOGO_BG = false for no background
                    ctx.fillStyle = '#fff';
                    rr(ctx, cx - lw / 2 - 12, cy - lh / 2 - 12, lw + 24, lh + 24, 12);
                    ctx.fill();
                }
                ctx.drawImage(logoImg, cx - lw / 2, cy - lh / 2, lw, lh);
            }
        }

        // ── generate / download ──────────────────────────────────────────────────

        const fileName = s => String(s.web_name).replace(/[^\w\-]+/g, '_') + '_QR.png';

        function download(canvas, name) {
            canvas.toBlob(b => {
                const a = document.createElement('a');
                a.href = URL.createObjectURL(b);
                a.download = name;
                a.click();
                setTimeout(() => URL.revokeObjectURL(a.href), 1000);
            });
        }

        // modal is moved to <body> so it is never clipped by the page layout
        const modalEl = document.getElementById('qrModal');
        document.body.appendChild(modalEl);
        const qrModal = new bootstrap.Modal(modalEl);

        async function generateQr(picks) {
            if (!picks || !picks.length) return;

            const grid = document.getElementById('qrGrid');
            grid.innerHTML = '';

            await Promise.all(picks.map(sys => {
                const box = document.createElement('div');
                box.className = 'qrg-card'; // compact preview size (see .qrg-card width)
                const canvas = document.createElement('canvas');
                canvas.width = W;
                canvas.height = H;
                canvas._sys = sys;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-outline-primary btn-sm w-100 mt-2';
                btn.innerHTML = '<i class="fa-solid fa-download me-1"></i> PNG';
                btn.onclick = () => download(canvas, fileName(sys));
                box.append(canvas, btn);
                grid.appendChild(box);
                return drawCard(canvas, sys);
            }));

            document.getElementById('qrModalCount').textContent = picks.length;
            qrModal.show();
        }

        // Print: each QR is printed at about 6.5 cm wide, several per page
        $('#qrPrint').on('click', function() {
            const imgs = [...document.querySelectorAll('#qrGrid canvas')]
                .map(c => `<div class="c"><img src="${c.toDataURL('image/png')}"></div>`).join('');
            const w = window.open('', '_blank', 'width=900,height=700');
            if (!w) {
                alert('Please allow pop-ups to print.');
                return;
            }
            w.document.write(`<!DOCTYPE html><html><head><title>System QR</title>
                <style>
                    @page { margin: 10mm; }
                    body { margin: 0; font-family: sans-serif; }
                    .wrap { display: flex; flex-wrap: wrap; gap: 8mm; justify-content: flex-start; }
                    .c { width: 65mm; page-break-inside: avoid; break-inside: avoid; }
                    .c img { width: 100%; display: block; }
                </style></head><body><div class="wrap">${imgs}</div>
                <script>window.onload = function(){ window.focus(); window.print(); };<\/script>
                </body></html>`);
            w.document.close();
        });

        $('#qrDownloadAll').on('click', async function() {
            for (const c of document.querySelectorAll('#qrGrid canvas')) {
                download(c, fileName(c._sys));
                await new Promise(r => setTimeout(r, 400)); // avoid browser blocking multiple downloads
            }
        });

        initSystemTable();
    });
</script>