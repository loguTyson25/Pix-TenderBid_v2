<!--sidebar-->
<?php echo view('common/sidebar'); ?>
<!-- Content Wrapper. Contains page content -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropify/dist/css/dropify.min.css">
<script src="https://cdn.jsdelivr.net/npm/dropify/dist/js/dropify.min.js"></script>

    <style>
        /* Base font and color scheme */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #212529;
            margin: 0;
            padding: 0;
            max-width: 100%;
            overflow-x:hidden;
        }
        h1, h3 {
            font-weight: 700;
            letter-spacing: 0.03em;
            color: #343a40;
        }
        /* Content wrapper to center content with spacing */
        .content-wrapper {
            padding: 0 15px 60px;
        }
        /* Content header style */
        .content-header {
            margin-bottom: 30px;
        }
        /* Card styling */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            border: none;
            transition: box-shadow 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 15px 25px rgba(0,0,0,0.15);
        }
        .card-info .card-header {
            background-color: #007bff;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 15px 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-info .card-header .card-tools button {
            color: #fff;
            font-size: 1.1rem;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .card-tools{
            display: flex;
            float: right;
            margin-left: 44%;
        }
        .card-info .card-header .card-tools button:hover {
            color: #cce5ff;
        }
        /* Tables */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.9rem;
            background: #fff;
        }
        thead tr {
            background-color: #e9f1ff;
            border-bottom: 2px solid #007bff;
        }
        thead th {
            font-weight: 600;
            padding: 12px 15px;
            color: #004085;
            text-align: left;
            user-select: none;
        }
        tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.3s ease;
        }
        tbody tr:hover {
            background-color: #f1faff;
        }
        tbody td {
            padding: 12px 15px;
            color: #495057;
            vertical-align: middle;
        }
        /* Table striped effect for better row distinction */
        tbody tr:nth-child(even) {
            background-color: #fdfefe;
        }
        /* Buttons */
        .btn {
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            user-select: none;
        }
        .btn-info {
            background-color: #007bff;
            color: white;
            box-shadow: 0 4px 12px rgba(0,123,255,0.4);
        }
        .btn-info:hover {
            background-color: #0056b3;
            box-shadow: 0 6px 18px rgba(0,86,179,0.6);
        }
        .btn-info.btn-xs {
            font-size: 0.75rem;
            border-radius: 5px;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            box-shadow: 0 4px 10px rgba(108,117,125,0.4);
        }
        .btn-secondary:hover {
            background-color: #545b62;
            box-shadow: 0 6px 16px rgba(84,91,98,0.6);
        }
        /* Icon size adjustments */
        .fa-minus, .fa-plus {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
            user-select: none;
        }
        /* Layout utilities */
        .text-right {
            text-align: right;
        }
        .text-sm {
            font-size: 0.9rem;
        }
        .mb-2 {
            margin-bottom: 0.75rem !important;
        }
        .d-none {
            display: none !important;
        }
        /* Input fields inside create/edit spans */
        input[type="text"] {
            width: 100%;
            font-size: 0.9rem;
            border: 1.8px solid #ced4da;
            border-radius: 6px;
            padding: 6px 10px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-weight: 500;
        }
        input[type="text"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
            outline: none;
        }
        select {
            font-size: 0.9rem;
            border-radius: 6px;
            padding: 6px 10px;
            border: 1.8px solid #ced4da;
            background-color: #fff;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-weight: 500;
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="%230072bf" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }
        select:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0,123,255,0.4);
            outline: none;
        }
        /* Button groups styling */
        .btn-group.btn-group-xs {
            display: inline-flex;
            gap: 6px;
        }
        /* For toggle buttons with icons only */
        .btn.btn-info.btn-xs i {
            font-size: 1rem;
        }
        /* Cursor pointer for clickable icons */
        button.btn:hover, .btn i:hover {
            cursor: pointer;
        }
        /* Align buttons vertically centered */
        .btn-group-xs > button {
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Controls spacing in the create/update inputs area */
        .hideshowst,
        .hideshowct,
        .hideshowwt,
        .hideshowsct,
        .hideshowswt {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        /* Smaller spacing for plus icons near buttons */
        th .fa-plus {
            margin-right: 6px;
            vertical-align: middle;
            color: #007bff;
        }
        /* Responsive layout fixes */
        @media (max-width: 767.98px) {
            .col-md-3, .col-md-4, .col-md-6, .col-md-12,
            .col-sm-5, .col-sm-6, .col-sm-12 {
                max-width: 100%;
                flex: 0 0 100%;
            }
            .row.col-sm-12 {
                display: flex;
                flex-wrap: wrap;
                gap: 30px;
                margin-bottom: 40px;
            }
            section.content {
                padding: 0 10px 20px;
            }
            .card .card-header h3.card-title {
                font-size: 1.2rem;
            }
        }

        /* Smooth collapse icon rotate on collapse toggle */
        [data-card-widget="collapse"][aria-expanded="true"] i.fas.fa-minus {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
        }

        /* Tooltip improvements - visible on hover */
        [title] {
            position: relative;
        }
        [title]:hover::after {
            content: attr(title);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: #007bff;
            color: white;
            padding: 4px 10px;
            font-size: 0.8rem;
            white-space: nowrap;
            border-radius: 4px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            opacity: 1;
            pointer-events: none;
            transition: opacity 0.3s ease;
            z-index: 10;
        }
        
    </style>
</head>
<body>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-5">
                    <h1 class="m-0">Application Settings</h1>
                </div><!-- /.col -->
                <div class="col-sm-5">

                </div><!-- /.col -->
                <div class="col-sm-2">

                </div><!-- /.col -->



            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row cfg-root">

                <!-- ===================== Configuration (category dropdown) ===================== -->
                <?php
                    $cfgGroups = cfgGroups();
                    $cfgCat = cfgCatalogue();
                    $cfgOver = cfgOverrides();
                    $cfgChangedBy = [];
                    foreach ($cfgCat as $ck => $cf) {
                        if (array_key_exists($ck, $cfgOver) && $cfgOver[$ck] !== (string) $cf['default']) {
                            $cfgChangedBy[$cf['group']] = ($cfgChangedBy[$cf['group']] ?? 0) + 1;
                        }
                    }
                    // the existing master-data cards below (title => label shown in the dropdown)
                    $cfgMasters = [
                        'Tender masters'      => ['Service Type' => 'Service Type', 'Category Type' => 'Category Type', 'Work Type' => 'Work Type', 'Scheme Name' => 'Scheme Name'],
                        'Organisation masters' => ['Divisions' => 'Division'],
                        'Contractor masters'  => ['Classes & category' => 'Contractor Class & Category'],
                    ];
                    $cfgDependents = [
                        'district'    => ['District', 'Districts belong to a Division.'],
                        'subworktype' => ['Sub Work Type', 'Sub work types belong to a Work Type.'],
                        'caste'       => ['Caste', 'Castes belong to a Community.'],
                    ];
                ?>
                <style>
                    .cfg-row { border-bottom: 1px solid #eef0f4; padding: 14px 10px; align-items: center; border-radius: 6px; transition: background 0.15s ease-in-out; }
                    .cfg-row:hover { background: #fbfcfe; }
                    .cfg-row:last-child { border-bottom: 0; }
                    .cfg-label { font-weight: 600; font-size: 14px; margin-bottom: 3px; color: #1e293b; }
                    .cfg-help { font-size: 12px; color: #64748b; line-height: 1.4; }
                    .cfg-default { font-size: 11.5px; color: #64748b; margin-top: 4px; word-break: break-word; }

                    /* Dropify & Preview Box Styling */
                    .dropify-wrapper {
                        border-radius: 8px !important;
                        border: 2px dashed #cbd5e1 !important;
                        background-color: #f8fafc !important;
                        font-family: inherit !important;
                        transition: all 0.2s ease-in-out !important;
                    }
                    .dropify-wrapper:hover {
                        border-color: #007bff !important;
                        background-color: #f0f7ff !important;
                    }
                    .dropify-wrapper .dropify-message p {
                        font-size: 13px !important;
                        font-weight: 600 !important;
                        color: #475569 !important;
                        margin: 4px 0 0 !important;
                    }
                    .dropify-wrapper .dropify-message .file-icon {
                        font-size: 24px !important;
                        color: #007bff !important;
                    }
                    .dropify-wrapper .dropify-preview {
                        background: repeating-conic-gradient(#f1f5f9 0% 25%, #ffffff 0% 50%) 50% / 14px 14px !important;
                    }
                    .dropify-wrapper .dropify-clear {
                        background: #dc3545 !important;
                        color: #fff !important;
                        border-radius: 4px !important;
                        padding: 3px 8px !important;
                        font-size: 11px !important;
                        font-weight: 600 !important;
                        border: none !important;
                    }
                    .cfg-live-preview-box {
                        background: #ffffff;
                        border: 1px solid #e2e8f0;
                        border-radius: 8px;
                        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
                    }
                    .cfg-preview-canvas {
                        background: repeating-conic-gradient(#f1f5f9 0% 25%, #ffffff 0% 50%) 50% / 14px 14px;
                        border: 1px solid #e2e8f0;
                        border-radius: 6px;
                        min-height: 80px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        padding: 8px;
                    }
                    .cfg-preview {
                        max-height: 75px;
                        max-width: 100%;
                        object-fit: contain;
                        display: block;
                    }
                    .cfg-section { font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #334155; margin: 22px 0 6px; padding-bottom: 4px; border-bottom: 2px solid #e2e8f0; }
                    .cfg-msg { font-size: 12px; margin-left: 4px; }
                    .cfg-colorbox { display: flex; gap: 8px; align-items: center; }
                    .cfg-colorbox input[type=color] { width: 44px; height: 38px; padding: 2px; border-radius: 4px; cursor: pointer; }
                    .cfg-action-btns { display: flex; gap: 6px; justify-content: flex-end; align-items: center; }
                    #depTable td, #depTable th { padding: .45rem .6rem; text-align: left; }
                    /* only the selected section is shown: the original master cards stay hidden until chosen from the dropdown */
                    .row.cfg-root > div:not(.cfg-keep):not(.cfg-show) { display: none !important; }
                    .row.cfg-root > div.cfg-show { flex: 0 0 100%; max-width: 100%; display: block !important; }
                    .cfg-hide { display: none !important; }
                    .cfg-only { flex: 0 0 100% !important; max-width: 100% !important; }
                    .cfg-switch .custom-control-label { font-weight: 700; font-size: 1.15rem; }
                    .cfg-title { font-size: 1.1rem; font-weight: 700; margin: 0; }
                </style>

                <div class="col-12 cfg-keep">
                    <div class="card card-primary card-outline">
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-end justify-content-between">
                                <div class="flex-grow-1 mr-3" style="max-width:560px;min-width:260px;">
                                    <label for="cfgCategory" class="mb-1 font-weight-bold">Category</label>
                                    <select id="cfgCategory" class="form-control"></select>
                                </div>
                                <div class="custom-control custom-switch cfg-switch mb-2">
                                    <input type="checkbox" class="custom-control-input" id="cfgDependent" name="cfg_dependent_switch">
                                    <label class="custom-control-label" for="cfgDependent">Dependent</label>
                                </div>
                            </div>
                            <div class="text-muted small mt-2" id="cfgCatNote"></div>
                        </div>
                    </div>
                </div>

                <!-- ---------- General Configuration (one group at a time) ---------- -->
                <div class="col-12 cfg-keep" id="cfgGeneralPanel" style="display:none">
                    <div class="card card-primary card-outline">
                        <div class="card-header"><h3 class="card-title" id="cfgGeneralTitle">General Configuration</h3></div>
                        <div class="card-body pt-2">
                            <p class="text-muted small mb-0">Each row saves on its own. Values you have not changed keep their original text. SMS messages, their template numbers and the SMS sender name are not configurable here.</p>
                            <?php foreach ($cfgGroups as $gk => $g): ?>
                                <div class="cfg-group" data-group="<?= esc($gk) ?>" style="display:none">
                                    <?php $lastSection = null; foreach ($cfgCat as $ck => $cf): if ($cf['group'] !== $gk) { continue; } ?>
                                        <?php if ($cf['section'] !== $lastSection): $lastSection = $cf['section']; ?>
                                            <div class="cfg-section"><?= esc($cf['section']) ?></div>
                                        <?php endif; ?>
                                        <?php $isChanged = array_key_exists($ck, $cfgOver) && $cfgOver[$ck] !== (string) $cf['default']; ?>
                                        <div class="row cfg-row <?= $isChanged ? 'is-changed' : '' ?> align-items-center mb-3 p-3 bg-white rounded shadow-sm border" data-key="<?= esc($ck) ?>" data-type="<?= esc($cf['type']) ?>" data-group="<?= esc($gk) ?>" style="border-left: 4px solid <?= $isChanged ? '#007bff' : '#cbd5e1' ?> !important;">
                                            <div class="col-lg-4 col-md-5 mb-2 mb-md-0">
                                                <div class="cfg-label font-weight-bold text-dark" style="font-size: 13.5px;">
                                                    <?= esc($cf['label']) ?> 
                                                    <span class="badge badge-info cfg-badge ml-1" style="<?= $isChanged ? '' : 'display:none' ?>">changed</span>
                                                </div>
                                                <?php if (! empty($cf['help'])): ?>
                                                    <div class="cfg-help text-muted small mt-1"><?= esc($cf['help']) ?></div>
                                                <?php endif; ?>

                                                <?php if ($cf['type'] === 'image'): ?>
                                                    <!-- Dedicated Live Preview Section -->
                                                    <div class="cfg-live-preview-box mt-2 p-2 border rounded" style="background:#f8fafc;">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="small font-weight-bold text-secondary"><i class="fas fa-eye mr-1 text-primary"></i>Live Preview:</span>
                                                            <div class="d-flex align-items-center" style="gap: 4px;">
                                                                <span class="badge <?= $isChanged ? 'badge-primary' : 'badge-secondary' ?> cfg-preview-pill" style="font-size: 10px;">
                                                                    <?= $isChanged ? 'Custom Logo' : 'Default' ?>
                                                                </span>
                                                                <button type="button" class="btn btn-outline-primary btn-xs cfg-btn-preview py-0 px-2" style="font-size: 10px; border-radius: 4px;" title="View larger image in modal">
                                                                    <i class="fas fa-search-plus mr-1"></i>View
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="cfg-preview-canvas text-center p-2 rounded position-relative" title="Click to view full image in modal">
                                                            <img class="cfg-preview img-fluid" 
                                                                 src="<?= esc(base_url(cfgImagePath($ck))) ?>" 
                                                                 data-original-src="<?= esc(base_url(cfgImagePath($ck))) ?>"
                                                                 onerror="if(!this.dataset.triedPublic && this.src.indexOf('/public/') === -1){ this.dataset.triedPublic='1'; this.src=this.src.replace('/images/branding/', '/public/images/branding/'); } else if(!this.dataset.triedDefault){ this.dataset.triedDefault='1'; this.src='<?= esc(base_url('images/tipslogo.png')) ?>'; } else { this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'160\' height=\'80\' viewBox=\'0 0 160 80\'><rect width=\'100%\' height=\'100%\' fill=\'%23f8fafc\' stroke=\'%23cbd5e1\' stroke-width=\'1\' rx=\'6\'/><text x=\'50%\' y=\'45%\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'%2364748b\' font-family=\'sans-serif\' font-size=\'13\' font-weight=\'bold\'>Pixous Logo</text><text x=\'50%\' y=\'70%\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'%2394a3b8\' font-family=\'sans-serif\' font-size=\'10\'>Upload to replace</text></svg>'; }" 
                                                                 alt="<?= esc($cf['label']) ?>"
                                                                 style="cursor: zoom-in; max-height: 75px; max-width: 100%; object-fit: contain; transition: transform 0.15s ease;">
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center mt-1 text-muted" style="font-size: 11px;">
                                                            <span><i class="fas fa-mouse-pointer mr-1 text-primary"></i>Click image or View</span>
                                                            <span class="font-weight-bold text-dark"><?= $ck === 'brand.favicon' ? 'PNG, JPG, WebP, ICO (max 2 MB)' : 'PNG, JPG, WebP (max 2 MB)' ?></span>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-lg-6 col-md-5 mb-2 mb-md-0">
                                                <?php if ($cf['type'] === 'image'): ?>
                                                    <label class="small font-weight-bold text-secondary mb-1">
                                                        <i class="fas fa-cloud-upload-alt mr-1 text-primary"></i>Drag & Drop or Choose Image:
                                                    </label>
                                                    <div class="cfg-dropify-wrapper">
                                                        <input type="file" 
                                                               class="dropify cfg-file" 
                                                               data-default-file="<?= esc(base_url(cfgImagePath($ck))) ?>" 
                                                               data-height="115" 
                                                               data-max-file-size="2M" 
                                                               data-allowed-file-extensions="<?= $ck === 'brand.favicon' ? 'png jpg jpeg webp ico' : 'png jpg jpeg webp' ?>" 
                                                               data-show-remove="true" />
                                                    </div>
                                                <?php elseif ($cf['type'] === 'color'): ?>
                                                    <div class="cfg-colorbox">
                                                        <input type="color" class="form-control cfg-color" value="<?= esc(cfg($ck)) ?>">
                                                        <input type="text" class="form-control cfg-input" value="<?= esc(cfg($ck)) ?>" maxlength="7" style="max-width:130px">
                                                    </div>
                                                    <div class="cfg-default">Default: <?= esc($cf['default']) ?></div>
                                                <?php else: ?>
                                                    <input type="text" class="form-control cfg-input" value="<?= esc(cfg($ck)) ?>" maxlength="<?= (int) ($cf['max'] ?? 255) ?>">
                                                    <?php
                                                    $dispDefault = str_ireplace([
                                                        'Tamil Nadu Adi Dravidar Housing & Development Corporation Ltd',
                                                        'Tamil Nadu Adi Dravidar Housing & Development Corporation',
                                                        'Tamilnadu Adi Dravidar Housing & Development Corporation',
                                                        'தமிழ்நாடு ஆதிதிராவிடர் வீட்டு வசதி மற்றும் மேம்பாட்டு கழகம்',
                                                        'TAHDCO'
                                                    ], [
                                                        'Pixous Technologies',
                                                        'Pixous Technologies',
                                                        'Pixous Technologies',
                                                        '',
                                                        'PIXOUS'
                                                    ], (string) $cf['default']);
                                                    ?>
                                                    <div class="cfg-default">Default: <?= $dispDefault === '' ? '(empty)' : esc($dispDefault) ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-lg-2 col-md-2 text-md-right text-center mt-2 mt-md-0">
                                                <div class="d-flex flex-md-column flex-row justify-content-center" style="gap: 8px;">
                                                    <button type="button" class="btn btn-primary btn-sm cfg-save shadow-sm py-2">
                                                        <i class="fas fa-save mr-1"></i> Save
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm cfg-reset shadow-sm py-2" style="<?= $isChanged ? '' : 'display:none' ?>" title="Revert to default">
                                                        <i class="fas fa-undo mr-1"></i> Reset
                                                    </button>
                                                </div>
                                                <div class="mt-2 text-center"><span class="cfg-msg font-weight-bold small"></span></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- ---------- Dependent Configuration (parent -> child values) ---------- -->
                <div class="col-12 cfg-keep" id="cfgDependentPanel" style="display:none">
                    <div class="card card-primary card-outline">
                        <div class="card-header"><h3 class="card-title" id="depTitle">Dependent Configuration</h3></div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="col-md-3 mb-2">
                                    <label class="mb-1" for="depParent" id="depParentLabel">Division</label>
                                    <select id="depParent" class="form-control"><option value="">Select…</option></select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="mb-1" for="depName">Value <span class="text-danger">*</span></label>
                                    <input type="text" id="depName" class="form-control" maxlength="100" placeholder="Name">
                                </div>
                                <div class="col-md-2 mb-2" id="depCodeBox">
                                    <label class="mb-1" for="depCode">Code</label>
                                    <input type="text" id="depCode" class="form-control" maxlength="10">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary mr-1" id="depSave">Add</button>
                                    <button type="button" class="btn btn-secondary" id="depCancel" style="display:none">Cancel</button>
                                </div>
                            </div>
                            <div><span id="depMsg" class="cfg-msg"></span></div>
                            <ul class="nav nav-pills mt-2" id="depTabs">
                                <li class="nav-item"><a class="nav-link active py-1" href="#" data-state="1">Active (<span id="depCntActive">0</span>)</a></li>
                                <li class="nav-item"><a class="nav-link py-1" href="#" data-state="0">Inactive (<span id="depCntInactive">0</span>)</a></li>
                            </ul>
                            <div class="text-muted small mt-1">Inactive values are hidden from the lists used to pick a value for a new record. Records that already use them are not changed.</div>
                            <div class="table-responsive mt-2">
                                <table class="table table-sm table-bordered mb-0" id="depTable">
                                    <thead><tr><th style="width:90px">Action</th><th>Value</th><th id="depCodeHead">Code</th></tr></thead>
                                    <tbody><tr><td colspan="3" class="text-muted">Choose a parent to see its values.</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <script type="application/json" id="cfgMenuData"><?= json_encode([
                    'normal' => array_merge(
                        [['label' => 'General', 'options' => array_map(fn($gk) => ['value' => 'g:' . $gk, 'label' => $cfgGroups[$gk][0], 'note' => $cfgGroups[$gk][1]], array_keys($cfgGroups))]],
                        array_map(fn($label, $items) => ['label' => $label, 'options' => array_map(fn($t, $l) => ['value' => 'm:' . $t, 'label' => $l, 'note' => ''], array_keys($items), array_values($items))], array_keys($cfgMasters), array_values($cfgMasters))
                    ),
                    'dependent' => [['label' => 'Dependent values', 'options' => array_map(fn($k, $d) => ['value' => 'd:' . $k, 'label' => $d[0], 'note' => $d[1]], array_keys($cfgDependents), array_values($cfgDependents))]],
                    'changed' => $cfgChangedBy,
                ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

                <div class="col-md-3 text-sm d-none">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">EMD & SD</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Value</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
 
    foreach($appVariables as $av): ?>
                                    <tr>
                                        <td><?=$av->varname;?></td>
                                        <td><?=$av->value1;?></td>
                                        <td class="text-right py-0 align-middle">
                                            <div class="btn-group btn-group-xs">
                                                <a href="#" class="btn btn-info btn-xs"><i
                                                        class="fas fa-pencil"></i></a>

                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>


                <div class="col-md-12 text-sm  ">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title col-sm-6">Classes & category</h3>
                            <div class="card-tools col-sm-6">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Class Type</th>
                                        <th>Category</th>
                                        <th>Min Amount</th>
                                        <th>Max Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
 
    foreach($classes1 as $cl): ?>
                                    <tr>
                                        <td><?=$cl->class_name;?></td>
                                        <td><?=$cl->category_name;?></td>
                                        <td><?=$cl->mini;?></td>
                                        <td><?=$cl->maxi;?></td>
                                        <td class="text-right py-0 align-middle">
                                            <div class="btn-group btn-group-xs">
                                                <!--<a href="#" class="btn btn-info btn-xs"><i class="fas fa-pencil"></i></a>-->

                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <!--Bid type-->
                <div class="col-md-4 text-sm  d-none">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Bid Type</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Bid type</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
 
    foreach($bidType as $bt): ?>
                                    <tr>
                                        <td><?=$bt->bid_type;?></td>

                                        <td class="text-right py-0 align-middle">
                                            <div class="btn-group btn-group-xs">
                                                <a href="#" class="btn btn-info btn-xs"><i
                                                        class="fas fa-pencil"></i></a>

                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                
                <div class="row col-sm-12">
                <!--Service type-->
                <div class="card card-info col-sm-6">
                        <div class="card-header">
                            <h3 class="card-title col-sm-6">Service Type</h3>
                            <div class="card-tools col-sm-6">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Service Type</th>
                                        <th>
                                            <span class="hideshowst d-none">
                                                <div class="container-fluid px-0">
                                                    <div class="row mb-2">
                                                        <div class="col-12">
                                                            <label class="form-label" for="">Service Type</label>
                                                            <input type="text" minlength="3" maxlength="50" value="">
                                                        </div>
                                                    </div>
                                                <button class="btn btn-info btn-xs createservicetype">Submit</button>
                                                <button class="btn btn-info btn-xs hideCreateSerivce">Cancel</button>
                                                </div>
                                            </span>
                                        </th>
                                        <th class="text-right">
                                            <i class="fas fa-plus"></i>
                                            <button class="btn btn-info btn-xs toggleCreateService">Create</button>
                                        </th>
                                    </tr>


                                </thead>

                                <tbody>
                                    <?php foreach ($servicetype as $st): ?>
                                    <tr>
                                        <td>
                                            <?php echo $st->service_type_main; ?>
                                        </td>
                                        <td></td>
                                        <td class="text-right py-0 align-middle">
                                            <!-- Hidden update section -->
                                            <span class="hideshowupdatewt d-none" data-id="<?= $st->service_type_main_id; ?>">
                                                <div class="container-fluid px-0">
                                                    <div class="row mb-2">
                                                        <div class="col-12">
                                                            <label class="form-label" for="">Service Type</label>
                                                            <input type="text" class="form-control servicetype-input" minlength="3" maxlength="50" value="<?= $st->service_type_main; ?>">
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-info btn-xs updateservicetype" data-id="<?= $st->service_type_main_id; ?>">
                                                        Update
                                                    </button>
                                                    <button class="btn btn-secondary btn-xs hideupdate">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </span>
                                            
                                            <!-- Edit toggle button -->
                                            <div class="btn-group btn-group-xs">
                                                <button class="btn btn-info btn-xs togglewtUpdate" data-id="<?= $st->service_type_main_id; ?>">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </button>
                                            </div>

                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>


                            </table>
                        </div>
                    </div>
                    

                <!--Category type-->
                <div class="card card-info col-sm-6">
                        <div class="card-header">
                            <h3 class="card-title col-sm-6">Category Type</h3>
                            <div class="card-tools col-sm-6">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Category Type</th>
                                        <th>
                                            <span class="hideshowct d-none">
                                                <label class="form-label" for="">Category Type</label>
                                                <input type="text" minlength="3" maxlength="50" value="">
                                                <button class="btn btn-info btn-xs createcategorytype">Submit</button>
                                                <button class="btn btn-info btn-xs hideCreateCategory">Cancel</button>
                                            </span>
                                        </th>
                                        <th class="text-right">
                                            <i class="fas fa-plus"></i>
                                            <button class="btn btn-info btn-xs toggleCreateCategory">Create</button>
                                        </th>
                                    </tr>


                                </thead>

                                <tbody>
                                    <?php foreach ($categorytype as $ct): ?>
                                    <tr>
                                        <td>
                                            <?php echo $ct->category_type_main; ?>
                                        </td>
                                        <td></td>
                                        <td class="text-right py-0 align-middle">
                                            <span class="hideshowupdatewt d-none"
                                                data-id="<?= $ct->category_type_main_id; ?>">
                                                <label class="form-label" for="">Category Type</label>
                                                <input type="text" minlength="3" maxlength="50"
                                                    value="<?= $ct->category_type_main; ?>">
                                                <button class="btn btn-info btn-xs updatecategorytype"
                                                    data-id="<?= $ct->category_type_main_id; ?>">Update</button>
                                                <button class="btn btn-info btn-xs hideupdate">Cancel</button>
                                            </span>
                                            <div class="btn-group btn-group-xs">
                                                <button class="btn btn-info btn-xs togglewtUpdate"
                                                    data-id="<?= $ct->category_type_main_id; ?>">
                                                    <i class="fas fa-pencil"></i>
                                                </button>
                                            </div> 
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>


                            </table>
                        </div>
                    </div>
                    
                
                    
                    
                </div>
                
                <div class="row col-sm-12">
                
                    <div class="col-md-6 text-sm">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title col-sm-6">Work Type</h3>
                                <div class="card-tools col-sm-6">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Work type</th>
                                            <th>
                                                <span class="hideshowwt d-none">
                                                    <label class="form-label" for="">Work Type</label>
                                                    <input type="text" minlength="3" maxlength="50" value="">
                                                    <button class="btn btn-info btn-xs createworktype">Submit</button>
                                                    <button class="btn btn-info btn-xs hideCreate">Cancel</button>
                                                </span>
                                            </th>
                                            <th class="text-right">
                                                <i class="fas fa-plus"></i>
                                                <button class="btn btn-info btn-xs toggleCreate">Create</button>
                                            </th>
                                        </tr>
    
    
                                    </thead>
    
                                    <tbody>
                                        <?php foreach ($worktype as $wt): ?>
                                        <tr>
                                            <td>
                                                <?php echo $wt->work_type_main; ?>
                                            </td>
                                            <td></td>
                                            <td class="text-right py-0 align-middle">
                                                <span class="hideshowupdatewt d-none"
                                                    data-id="<?= $wt->work_type_main_id; ?>">
                                                    <label class="form-label" for="">Work Type</label>
                                                    <input type="text" minlength="3" maxlength="50"
                                                        value="<?= $wt->work_type_main; ?>">
                                                    <button class="btn btn-info btn-xs updateworktype"
                                                        data-id="<?= $wt->work_type_main_id; ?>">Update</button>
                                                    <button class="btn btn-info btn-xs hideupdate">Cancel</button>
                                                </span>
                                                <div class="btn-group btn-group-xs">
                                                    <button class="btn btn-info btn-xs togglewtUpdate"
                                                        data-id="<?= $wt->work_type_main_id; ?>">
                                                        <i class="fas fa-pencil"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
    
                        
                </div>
                
                <div class="card card-info col-sm-6">
                            <div class="card-header">
                                <h3 class="card-title col-sm-6">Scheme Name</h3>
                                <div class="card-tools col-sm-6">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Scheme Name</th>
                                            <th>
                                                <span class="hideshowsct d-none">
                                                    <label class="form-label" for="">Scheme Name</label>
                                                    <input type="text" minlength="3" maxlength="50" value="">
                                                    <button class="btn btn-info btn-xs createschemetype">Submit</button>
                                                    <button class="btn btn-info btn-xs hideCreatescheme">Cancel</button>
                                                </span>
                                            </th>
                                            <th class="text-right">
                                                <i class="fas fa-plus"></i>
                                                <button class="btn btn-info btn-xs toggleCreatescheme">Create</button>
                                            </th>
                                        </tr>
    
    
                                    </thead>
    
                                    <tbody>
                                        <?php foreach ($schemetype as $sct): ?>
                                        <tr>
                                            <td>
                                                <?php echo $sct->Sname; ?>
                                            </td>
                                            <td></td>
                                            <td class="text-right py-0 align-middle">
                                                <span class="hideshowupdatewt d-none"
                                                    data-id="<?= $sct->Sid; ?>">
                                                    <label class="form-label" for="">Scheme Name</label>
                                                    <input type="text" minlength="3" maxlength="50"
                                                        value="<?= $sct->Sname; ?>">
                                                    <button class="btn btn-info btn-xs updateschemetype"
                                                        data-id="<?= $sct->Sid; ?>">Update</button>
                                                    <button class="btn btn-info btn-xs hideupdate">Cancel</button>
                                                </span>
                                                <div class="btn-group btn-group-xs">
                                                    <button class="btn btn-info btn-xs togglewtUpdate"
                                                        data-id="<?= $sct->Sid; ?>">
                                                        <i class="fas fa-pencil"></i>
                                                    </button>
                                                </div> 
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
    
    
                                </table>
                            </div>
                    </div>
                    
                    
                    
                   
                    
                </div>


                <!--Districts-->
                
                
                    
                    
                    <div class="card col-md-12 card-info">
                            <div class="card-header">
                                <h3 class="card-title col-sm-6"> Sub Work Type</h3>
                                <div class="card-tools col-sm-6">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Sub Work Type</th>
                                            <th>Sub Work Type Code</th>
                                            <th>Work Type</th>
                                           
                                            <th> 
                                                <button class="btn btn-info btn-xs toggleSubWorkCreate">Create</button>
    
                                                <span class="hideshowswt d-none">
                                                    <div class="container-fluid px-0">
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <label class="form-label" for="">Sub Work Type</label>
                                                                <input type="text" class="form-control form-control-sm" minlength="3" maxlength="50" value="" placeholder="Enter Sub Work Type">
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <label class="form-label" for="">Sub Work Type Code</label>
                                                                <input type="text" class="form-control form-control-sm" minlength="3" maxlength="5" id="new_swt_code" value="" placeholder="Sub Work Type Code">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <label class="form-label" for="">Work Type</label>
                                                                <select class="form-select form-select-sm select-worktype" id="new_worktype_id">
                                                                    <?php foreach($worktype as $wt): ?>
                                                                        <option 
                                                                            value="<?= $wt->work_type_main; ?>" 
                                                                            data-id="<?= $wt->work_type_main_id; ?>">
                                                                            <?= $wt->work_type_main; ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                        

                                                        
                                                        <div class="row">
                                                            <div class="col-6 text-left">
                                                                <button class="btn btn-info btn-sm createsubworktype">
                                                                    <i class="fas fa-check"></i> Submit
                                                                </button>
                                                            </div>
                                                            <div class="col-6 text-right">
                                                                <button class="btn btn-secondary btn-sm hidesubworkCreate">
                                                                    <i class="fas fa-times"></i> Cancel
                                                                </button>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </span>


                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($subworktype as $swt): ?>
                                        <tr>
                                            <td><?=$swt->work_type_sub;?></td>
                                            <td><?=$swt->work_type_sub_code;?></td>
                                            <td><?=$swt->work_type_main;?></td> 
                                            
                                            <td class="py-0 align-middle" style="color:#004089;">
                                                <!-- Hidden editable input fields for sub work type -->
                                                <span style="display:none;" id="togglesubworktype_<?= $swt->work_type_id; ?>">
                                                    <div class="container-fluid px-0">
                                                        
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <!-- Sub Work Type Name -->
                                                                <label for="getswt_<?= $swt->work_type_id; ?>" class="form-label">Sub Work Type</label>
                                                                <input type="text" id="getswt_<?= $swt->work_type_id; ?>" value="<?= $swt->work_type_sub; ?>" placeholder="Sub Work Type" class="form-control form-control-sm" />
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <!-- Sub Work Type Code -->
                                                                <label for="getswtcode_<?= $swt->work_type_id; ?>" class="form-label mt-2">Sub Work Type Code</label>
                                                                <input type="text" minlength="3" maxlength="5" id="getswtcode_<?= $swt->work_type_id; ?>" value="<?= $swt->work_type_sub_code; ?>" placeholder="Code" class="form-control form-control-sm" />
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mb-2">
                                                            <div class="col-12">
                                                                <!-- Dropdown for Work Type Main -->
                                                                <label for="getworktype_<?= $swt->work_type_id; ?>" class="form-label mt-2">Work Type</label>
                                                                <select id="getworktype_<?= $swt->work_type_id; ?>" class="form-select form-select-sm">
                                                                    <?php foreach($worktype as $wt): ?> 
                                                                        <option 
                                                                            value="<?= $wt->work_type_main; ?>"  
                                                                            data-id="<?= $wt->work_type_main_id; ?>"
                                                                            <?= ($wt->work_type_main == $swt->work_type_main) ? 'selected' : ''; ?>>
                                                                            <?= $wt->work_type_main; ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                
                                                    <!-- Update and Cancel Buttons -->
                                                    <div class="mt-3">
                                                        <button class="btn btn-info btn-xs updatesubworktype" data-id="<?= $swt->work_type_id; ?>">Update</button>
                                                        <button class="btn btn-danger btn-xs hidespanswt" data-id="<?= $swt->work_type_id; ?>">Cancel</button>
                                                    </div>
                                                </div>
                                                
                                            </span>

    
                                                <!-- Edit Button (Visible by default) -->
                                                <div class="btn-group btn-group-xs">
                                                    <button class="btn btn-info btn-xs toggleswtUpdate"
                                                        data-id="<?=$swt->work_type_id;?>">
                                                        <i class="fas fa-pencil-alt"></i> Edit
                                                    </button>
                                                </div>
                                            </td>
    
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
    
                                </table>
                            </div>
    
                        </div>
                

                <!--Sub Work type-->
                    <div class="card col-md-12 card-info"> 
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title col-sm-6">Districts</h3>
                            <div class="card-tools col-sm-6">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>District name</th>
                                        <th>Division name</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
 
                                    foreach($districts as $dt): ?>
                                    <tr>
                                        <td><?=$dt->district_name;?></td>
                                        <td><?=$dt->division_name;?></td>
                                        <td class="text-right py-0 align-middle">
                                            <span class="d-none" id="toggleDivision_<?=$dt->district_id;?>">
                                                <select id="getDivision_<?=$dt->district_id;?>">
                                                    <?php
 
                                                foreach($divisions as $dv1): ?>
                                                    <option value="<?=$dv1->division_id;?>"><?=$dv1->division_name;?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button class="btn btn-info btn-xs updateDistrict"
                                                    id="btnUpdate_<?=$dt->district_id;?>"
                                                    data-id="<?=$dt->district_id;?>">Update</button>
                                                <button class="btn btn-info btn-xs hidespan"
                                                    data-id="<?=$dt->district_id;?>">Cancel</button>
                                            </span>
                                            <div class="btn-group btn-group-xs">
                                                <button class="btn btn-info btn-xs toggleUpdate"
                                                    data-id="<?=$dt->district_id;?>"><i
                                                        class="fas fa-pencil"></i></button>

                                            </div>

                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                     </div>
                    </div>
                

            <div class="col-sm-12 row">
                    
                </div>
                <!--Divisions-->
                <div class="col-md-6 text-sm d-none">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Divisions</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Division name</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
 
    foreach($divisions as $dv): ?>
                                    <tr>
                                        <td><?=$dv->division_name;?></td>

                                        <td class="text-right py-0 align-middle">
                                            <div class="btn-group btn-group-xs">
                                                <a href="#" class="btn btn-info btn-xs"><i
                                                        class="fas fa-pencil"></i></a>

                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- /.content -->

    <!-- /.content-wrapper -->

</div>

<!-- ./wrapper -->

<script>
    $(document).ready(function () {
        // Show the span when the "Create" button is clicked
        $('.toggleCreate').on('click', function () {
            console.log('Show button clicked');
            // Show all elements with the class hideshowwt
            $('.hideshowwt').removeClass('d-none');
        });
        
         $('.hideCreatescheme').on('click', function () {
            console.log('Show button clicked');
            // Show all elements with the class hideshowwt
            $('.hideshowsct').addClass('d-none');
        });
        
        
        
        
        $('.toggleCreateService').on('click', function () {
            console.log('Show button clicked');
            // Show all elements with the class hideshowwt
            $('.hideshowst').removeClass('d-none');
        });
        
        $('.toggleCreateCategory').on('click', function () {
            console.log('Show button clicked');
            // Show all elements with the class hideshowwt
            $('.hideshowct').removeClass('d-none');
        });
        
        $('.toggleCreatescheme').on('click', function () {
            console.log('Show button clicked');
            // Show all elements with the class hideshowwt
            $('.hideshowsct').removeClass('d-none');
        });
        
        
        

        // Event handler for the Cancel button
        $('.hideCreate').on('click', function () {
            console.log('Cancel button clicked');
            // Hide all elements with the class hideshowwt
            $('.hideshowwt').addClass('d-none');
        });
        
        $('.hideCreateSerivce').on('click', function () {
            console.log('Cancel button clicked');
            // Hide all elements with the class hideshowwt
            $('.hideshowst').addClass('d-none');
        });
        
        $('.hideCreateCategory').on('click', function () {
            console.log('Cancel button clicked');
            // Hide all elements with the class hideshowwt
            $('.hideshowct').addClass('d-none');
        });
        
        
        
        

        // Submit the data when the "Submit" button is clicked
        $('.createworktype').on('click', function () {
    var workTypeMain = $(this).siblings('input').val().trim(); // Trim input

    $.ajax({
        url: '<?php echo site_url('createworktype'); ?>',
        type: 'POST',
        data: {
            work_type_main: workTypeMain
        },
        dataType: 'json',
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Work type inserted successfully!',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('.hideshowwt').hide();
                    location.reload();
                });
            } else if (response.status === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'This work type already exists.',
                    confirmButtonColor: '#f0ad4e',
                    confirmButtonText: 'OK'
                });
            } else if (response.status === "error") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An unexpected error occurred.',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Retry'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unknown Response',
                    text: 'Received an unexpected response from the server.',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Request Error',
                text: 'An error occurred while submitting the work type.',
                confirmButtonColor: '#d33'
            });
        }
    });
});


        
         $('.createservicetype').on('click', function () {
    var $btn = $(this);
    var serviceTypeMain = $btn.closest('span').find('input').val()?.trim() || '';

    // Validate input length
    if (serviceTypeMain.length < 3 || serviceTypeMain.length > 50) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Input',
            text: 'Service type must be between 3 and 50 characters.',
            confirmButtonColor: '#f0ad4e'
        });
        return;
    }

    $btn.prop('disabled', true); // Prevent multiple clicks

    $.ajax({
        url: '<?php echo site_url('createservicetype'); ?>',
        type: 'POST',
        data: { 
            service_type_main: serviceTypeMain
        },
        dataType: 'json',
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Service type inserted successfully!',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('.hideshowst').hide();
                    location.reload();
                });
            } else if (response.status === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'This service type already exists.',
                    confirmButtonColor: '#f0ad4e'
                });
            } else if (response.status === "error") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An unexpected error occurred.',
                    confirmButtonColor: '#d33'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unexpected Response',
                    text: 'The server returned an unexpected result.',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'AJAX Error',
                text: 'An error occurred while submitting the service type.',
                confirmButtonColor: '#d33'
            });
        },
        complete: function () {
            $btn.prop('disabled', false); // Re-enable button
        }
    });
});



        
        $('.createcategorytype').on('click', function () {
    var categoryTypeMain = $(this).siblings('input').val().trim();

    $.ajax({
        url: '<?php echo site_url('createcategorytype'); ?>',
        type: 'POST',
        data: { 
            category_type_main: categoryTypeMain
        },
        dataType: 'json',
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Category inserted successfully!',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('.hideshowct').hide();
                    location.reload();
                });
            } else if (response.status === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'This Category Type already exists.',
                    confirmButtonColor: '#f0ad4e'
                });
            } else if (response.status === "error") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An unexpected error occurred.',
                    confirmButtonColor: '#d33'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unexpected Response',
                    text: 'The server returned an unknown result.',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'AJAX Error',
                text: 'An error occurred while submitting the category.',
                confirmButtonColor: '#d33'
            });
        }
    });
});


        
       $('.createschemetype').on('click', function () {
    var schemeTypeMain = $(this).siblings('input').val().trim(); // Clean input

    $.ajax({
        url: '<?php echo site_url('createschemetype'); ?>',
        type: 'POST',
        data: { 
            scheme_type_main: schemeTypeMain
        },
        dataType: 'json',
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Scheme type inserted successfully!',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('.hideshowsct').hide();
                    location.reload();
                });
            } else if (response.status === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'This Scheme Name already exists.',
                    confirmButtonColor: '#f0ad4e'
                });
            } else if (response.status === "error") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An unexpected error occurred.',
                    confirmButtonColor: '#d33'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unexpected Response',
                    text: 'The server returned an unknown result.',
                    confirmButtonColor: '#d33'
                });
            } 
        },
        error: function (xhr, status, error) {
            console.error(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'AJAX Error',
                text: 'An error occurred while submitting the scheme type.',
                confirmButtonColor: '#d33'
            });
        }
    });
});


        
        
        
        
        
        
        
        
        
    });


    $(document).ready(function () {
        // Show the span when the "Update" button is clicked
        $('.togglewtUpdate').on('click', function () {
            console.log('Show button clicked');
            // Show the update input and buttons
            $(this).closest('td').find('.hideshowupdatewt').removeClass('d-none');
        });

        // Event handler for the Cancel button
        $('.hideupdate').on('click', function () {
            console.log('Cancel button clicked');
            // Hide the update form
            $(this).closest('.hideshowupdatewt').addClass('d-none');
        });
        // Submit the data when the "Update" button is clicked
        // Delegate the event handler for dynamically generated buttons
    });

    $(document).on('click', '.updateworktype', function () {
    var workTypeId = $(this).data('id');
    var workTypeMain = $(this).closest('span').find('input').val().trim();

    // Input validation
    if (workTypeMain.length < 3 || workTypeMain.length > 50) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Input',
            text: 'Work type must be between 3 and 50 characters.',
            confirmButtonText: 'OK'
        });
        return;
    }

    $.ajax({
        url: '<?php echo base_url('updateworktype'); ?>',
        type: 'POST',
        data: {
            wtid: workTypeId,
            work_type_main: workTypeMain
        },
        success: function (response) {
            const trimmed = response.trim();

            if (trimmed === "true") {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Work Type updated successfully.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload(); // Reload page after update
                });
            } else if (trimmed === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'Work Type is already exists.',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: 'Unable to update the Work Type. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Something went wrong while connecting to the server.',
                footer: '<small>Check the console for more details.</small>'
            });
        }
    });
});

    
    $(document).on('click', '.updateservicetype', function () {
    var serviceTypeId = $(this).data('id');
    var serviceTypeMain = $(this).closest('span').find('input').val().trim();

    // Frontend input validation
    if (serviceTypeMain.length < 3 || serviceTypeMain.length > 50) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Input',
            text: 'Service type must be between 3 and 50 characters.',
            confirmButtonText: 'OK'
        });
        return;
    }

    // AJAX request
    $.ajax({
        url: '<?php echo base_url('updateservicetype'); ?>',
        type: 'POST',
        data: {
            stid: serviceTypeId,
            service_type_main: serviceTypeMain
        },
        success: function (response) {
            const trimmed = response.trim();

            if (trimmed === "true") {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Service type updated successfully.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload(); // Reload page after update
                });
            } else if (trimmed === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'Work Type is already exists.',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: 'Unable to update the service type. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);  // For debugging
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Something went wrong while connecting to the server.',
                footer: '<small>Check the console for more details.</small>'
            });
        }
    });
});

    
    $(document).on('click', '.updatecategorytype', function () {
    var categoryTypeId = $(this).data('id');
    var categoryTypeMain = $(this).closest('span').find('input').val().trim();

    // Validate input length
    if (categoryTypeMain.length < 3 || categoryTypeMain.length > 50) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Input',
            text: 'Category type must be between 3 and 50 characters.',
            confirmButtonText: 'OK'
        });
        return;
    }

    console.log('Category Type ID:', categoryTypeId);
    console.log('Category Type Main:', categoryTypeMain);

    $.ajax({
        url: '<?php echo base_url('updatecategorytype'); ?>',
        type: 'POST',
        data: {
            ctid: categoryTypeId,
            category_type_main: categoryTypeMain
        },
        success: function (response) {
            const trimmed = response.trim();

            if (trimmed === "true") {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Category type updated successfully.',
                    confirmButtonText: 'OK'
                }).then(() => { 
                    location.reload(); // Reload after update
                });
            } else if (trimmed === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'Category Type is already exists.',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: 'Unable to update the category type. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Something went wrong while connecting to the server.',
                footer: '<small>Check console for details.</small>'
            });
        }
    });
});

    
    
    
    $(document).on('click', '.updateschemetype', function () {
    var schemeTypeId = $(this).data('id');
    var schemeTypeMain = $(this).closest('span').find('input').val();

    console.log('scheme Type ID:', schemeTypeId);
    console.log('scheme Type Main:', schemeTypeMain);

    $.ajax({
        url: '<?php echo base_url('updateschemetype'); ?>',
        type: 'POST',
        data: {
            Sid: schemeTypeId,
            Sname: schemeTypeMain
        },
        success: function (response) {
    const trimmedResponse = response.trim();

    if (trimmedResponse === "true") {
        Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: 'Scheme Name updated successfully.',
            confirmButtonText: 'OK'
        }).then(() => {
            location.reload(); // Reload after user clicks OK
        });
    } else if (trimmedResponse === "duplicate") {
        Swal.fire({
            icon: 'warning',
            title: 'Duplicate Entry',
            text: 'A Scheme Name already exists.',
            confirmButtonText: 'OK'
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: 'Failed to update data!',
            confirmButtonText: 'Retry'
        });
    }
}

    });
});

    // Event delegation for dynamically added or existing elements
    $(document).on('click', '.toggleSubWorkCreate', function () {
        console.log('Show button clicked');
        // Show the update input and buttons
        $(this).closest('th').find('.hideshowswt').removeClass('d-none');
    });

    // Event delegation for Cancel button
    $(document).on('click', '.hidesubworkCreate', function () {
        console.log('Cancel button clicked');
        // Hide the update form
        $(this).closest('.hideshowswt').addClass('d-none');
    });
   $(document).on('click', '.createsubworktype', function () {
    var $container = $(this).closest('.container-fluid');

    var subWorkType = $container.find('input[placeholder="Enter Sub Work Type"]').val()?.trim() || '';
    var subWorkTypeCode = $container.find('input[placeholder="Sub Work Type Code"]').val()?.trim() || '';

    var $selectedOption = $container.find('.select-worktype option:selected');
    var workType = $selectedOption.val();
    var work_type_main_id = $selectedOption.data('id');


    $.ajax({
        url: '<?php echo base_url('createsubworktype'); ?>',
        type: 'POST',
        data: {
            work_type_sub: subWorkType,
            work_type_sub_code: subWorkTypeCode,
            work_type_main: workType,
            work_type_main_id: work_type_main_id
        },
        dataType: 'json',
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Sub Work Type inserted successfully!',
                    confirmButtonColor: '#3085d6'
                }).then(() => location.reload());
            } else if (response.status === "duplicate") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Duplicate Entry',
                    text: 'This Sub Work Type already exists.',
                    confirmButtonColor: '#f0ad4e'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Something went wrong during insertion.',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Request Failed',
                text: 'An error occurred while submitting the data.',
                confirmButtonColor: '#d33'
            });
        }
    });
});


</script>


<script>
// Configuration page: one Category dropdown (+ Dependent switch) shows only the selected section. Self-contained.
(function () {
    var $ = window.jQuery;
    var base = '<?= rtrim(base_url(), '/') ?>/';
    var menu = JSON.parse(document.getElementById('cfgMenuData').textContent);
    var store = {
        get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
        set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
    };
    function say($el, ok, text) { $el.text(text || '').css('color', ok ? '#28a745' : '#dc3545'); }
    function errText(xhr) { return (xhr.responseJSON && xhr.responseJSON.message) || ('Request failed (HTTP ' + xhr.status + ')'); }

    // the original master-data cards, found by their titles (they stay hidden until chosen)
    var cards = {};
    $('.row.cfg-root > div:not(.cfg-keep) .card').each(function () {
        var t = $.trim($(this).find('h3.card-title').first().text());
        if (t) { cards[t] = $(this); }
    });
    function resetCards() {
        $('.row.cfg-root > div.cfg-show').removeClass('cfg-show');
        $('.cfg-hide').removeClass('cfg-hide');
        $('.cfg-only').removeClass('cfg-only');
    }
    // show exactly one original card, even when the page put two cards side by side
    function showCard($card) {
        var $top = $card.closest('.row.cfg-root > div');
        $top.addClass('cfg-show');
        $top.find('.card').not($card).each(function () {
            var $par = $(this).parent();
            ($par.has($card).length ? $(this) : $par).addClass('cfg-hide');
        });
        $card.parent().addClass('cfg-only');
    }

    var mode = 'normal';
    var dep = { category: 'district', editId: 0 };

    function changedLabel(o) {
        var n = menu.changed[o.value.replace(/^g:/, '')];
        return o.label + (o.value.indexOf('g:') === 0 && n ? ' (' + n + ' changed)' : '');
    }
    function fill(selected) {
        var $s = $('#cfgCategory').empty();
        menu[mode].forEach(function (g) {
            var $g = $('<optgroup>').attr('label', g.label);
            g.options.forEach(function (o) { $g.append($('<option>').val(o.value).text(changedLabel(o)).attr('data-note', o.note || '').attr('data-label', o.label)); });
            $s.append($g);
        });
        if (selected && $s.find('option[value="' + selected + '"]').length) { $s.val(selected); }
    }

    function show() {
        var v = $('#cfgCategory').val(), $o = $('#cfgCategory option:selected');
        if (!v) { return; }
        store.set('cfgLast_' + mode, v); store.set('cfgMode', mode);
        $('#cfgGeneralPanel, #cfgDependentPanel').hide();
        resetCards();
        $('#cfgCatNote').text($o.attr('data-note') || '');
        var kind = v.charAt(0), key = v.slice(2);
        if (kind === 'g') {
            var $grp = $('.cfg-group').hide().filter('[data-group="' + key + '"]').show();
            $('#cfgGeneralTitle').text($o.attr('data-label'));
            $('#cfgCatNote').text(($o.attr('data-note') || '') + ' ' + $('.cfg-group[data-group="' + key + '"] .cfg-row').length + ' settings in this group.');
            $('#cfgGeneralPanel').show();
            initDropify($grp);
        } else if (kind === 'm') {
            if (cards[key]) { showCard(cards[key]); }
        } else if (kind === 'd') {
            dep.category = key;
            $('#depTitle').text($o.attr('data-label') + ' (Dependent)');
            $('#cfgDependentPanel').show();
            loadParents();
        }
    }

    $('#cfgCategory').on('change', show);
    $('#cfgDependent').on('change', function () {
        mode = this.checked ? 'dependent' : 'normal';
        fill(store.get('cfgLast_' + mode));
        show();
    });

    // ---- General Configuration rows
    function refreshChanged() {
        menu.changed = {};
        $('.cfg-row.is-changed').each(function () { var g = $(this).data('group'); menu.changed[g] = (menu.changed[g] || 0) + 1; });
        if (mode === 'normal') {
            $('#cfgCategory option').each(function () {
                var v = $(this).val();
                if (v.indexOf('g:') === 0) { var n = menu.changed[v.slice(2)]; $(this).text($(this).attr('data-label') + (n ? ' (' + n + ' changed)' : '')); }
            });
        }
    }
    function initDropify($context) {
        if (typeof $.fn.dropify === 'undefined') {
            $.getScript('https://cdn.jsdelivr.net/npm/dropify/dist/js/dropify.min.js', function () {
                initDropify($context);
            });
            return;
        }
        var $elems = ($context && $context.length) ? $context.find('.dropify') : $('.dropify');
        $elems.each(function () {
            var $el = $(this);
            if (!$el.data('dropify')) {
                $el.dropify({
                    messages: {
                        'default': 'Drag & drop an image or click to browse',
                        'replace': 'Drag & drop or click to replace',
                        'remove':  '<i class="fas fa-trash-alt mr-1"></i> Remove',
                        'error':   'File upload error'
                    },
                    error: {
                        'fileSize': 'File is too large ({{ value }} max).',
                        'fileExtension': 'Only image files allowed ({{ value }}).'
                    }
                });
            }
        });
    }

    function applyState($row, r) {
        $row.toggleClass('is-changed', !!r.changed);
        $row.find('.cfg-badge').toggle(!!r.changed);
        $row.find('.cfg-reset').toggle(!!r.changed);
        if (r.image) {
            var $img = $row.find('.cfg-preview');
            delete $img[0].dataset.triedPublic;
            delete $img[0].dataset.triedDefault;
            var cleanUrl = r.image + (r.image.indexOf('?') < 0 ? '?v=' + Date.now() : '&v=' + Date.now());
            $img.attr('src', cleanUrl).data('original-src', cleanUrl);
            $row.find('.cfg-preview-pill')
                .removeClass('badge-warning badge-secondary badge-info badge-success')
                .addClass(r.changed ? 'badge-primary' : 'badge-secondary')
                .text(r.changed ? 'Custom Logo' : 'Default');

            var $dr = $row.find('.dropify');
            if ($dr.length && $.fn.dropify) {
                var dr = $dr.data('dropify');
                if (dr) {
                    dr.resetPreview();
                    dr.clearElement();
                    dr.settings.defaultFile = cleanUrl;
                    dr.destroy();
                    dr.init();
                }
            }
        } else {
            $row.find('.cfg-input').val(r.value);
            $row.find('.cfg-color').val(r.value);
        }
        refreshChanged();
    }

    // Live preview when selecting a file via Dropify or standard input
    $(document).on('change', '.dropify, .cfg-file', function () {
        var $row = $(this).closest('.cfg-row');
        var file = this.files ? this.files[0] : null;
        if (file) {
            if (window.URL && window.URL.createObjectURL) {
                var previewUrl = window.URL.createObjectURL(file);
                $row.find('.cfg-preview').attr('src', previewUrl);
                $row.find('.cfg-preview-pill')
                    .removeClass('badge-secondary badge-primary badge-info badge-success')
                    .addClass('badge-warning')
                    .text('Preview (Unsaved)');
            }
            $row.find('.cfg-save').addClass('btn-success').removeClass('btn-primary');
        }
    });

    // Image removal: SweetAlert2 confirmation dialog before removal
    $(document).on('click', '.dropify-clear', function (e) {
        var $btn = $(this);
        if ($btn.data('clearing-confirmed')) {
            $btn.removeData('clearing-confirmed');
            var $row = $btn.closest('.cfg-row');
            var origSrc = $row.find('.cfg-preview').data('original-src') || $row.find('.dropify').attr('data-default-file');
            if (origSrc) {
                $row.find('.cfg-preview').attr('src', origSrc);
                var isChanged = $row.hasClass('is-changed');
                $row.find('.cfg-preview-pill')
                    .removeClass('badge-warning')
                    .addClass(isChanged ? 'badge-primary' : 'badge-secondary')
                    .text(isChanged ? 'Custom Logo' : 'Default');
            }
            $row.find('.cfg-save').removeClass('btn-success').addClass('btn-primary');
            return true;
        }

        e.preventDefault();
        e.stopImmediatePropagation();

        var $row = $btn.closest('.cfg-row');
        var label = $row.find('.cfg-label').text().replace('changed', '').trim();

        if (window.Swal) {
            Swal.fire({
                title: 'Remove Image Selection?',
                text: 'Are you sure you want to remove the selected picture for ' + label + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Yes, remove',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    $btn.data('clearing-confirmed', true);
                    $btn.trigger('click');
                }
            });
        } else if (confirm('Remove the selected image?')) {
            $btn.data('clearing-confirmed', true);
            $btn.trigger('click');
        }
        return false;
    });

    // Image zoom preview modal on click of preview image or View button
    $(document).on('click', '.cfg-preview, .cfg-btn-preview', function () {
        var $row = $(this).closest('.cfg-row');
        var $img = $row.find('.cfg-preview');
        var src = $img.attr('src');
        var label = $row.find('.cfg-label').text().replace('changed', '').trim();
        if (window.Swal && src) {
            Swal.fire({
                title: label,
                imageUrl: src,
                imageAlt: label,
                imageHeight: 240,
                showCloseButton: true,
                showConfirmButton: false,
                backdrop: 'rgba(15, 23, 42, 0.75)'
            });
        }
    });

    // Dropify client-side validation warnings via SweetAlert2
    $(document).on('dropify.error.fileSize', '.dropify', function () {
        if (window.Swal) {
            Swal.fire({
                icon: 'warning',
                title: 'File Size Exceeded',
                text: 'The selected image exceeds the 2 MB maximum size limit. Please select an image smaller than 2 MB.',
                confirmButtonColor: '#007bff'
            });
        }
    });

    $(document).on('dropify.error.fileExtension dropify.error.imageFormat', '.dropify', function () {
        var $row = $(this).closest('.cfg-row');
        var key = $row.data('key');
        var formats = (key === 'brand.favicon') ? 'PNG, JPG, JPEG, WebP, or ICO' : 'PNG, JPG, JPEG, or WebP';
        if (window.Swal) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Image Format',
                text: 'Only ' + formats + ' format images are supported. Please select a valid file.',
                confirmButtonColor: '#007bff'
            });
        }
    });

    $(document).on('input', '.cfg-color', function () { $(this).closest('.cfg-row').find('.cfg-input').val(this.value); });
    $(document).on('input', '.cfg-row[data-type="color"] .cfg-input', function () {
        if (/^#[0-9a-fA-F]{6}$/.test(this.value)) { $(this).closest('.cfg-row').find('.cfg-color').val(this.value); }
    });

    $(document).on('click', '.cfg-save', function () {
        var $row = $(this).closest('.cfg-row'), key = $row.data('key'), type = $row.data('type'), $msg = $row.find('.cfg-msg'), $btn = $(this), req;
        var originalBtnHtml = $btn.html();

        if (type === 'image') {
            var fileInput = $row.find('.cfg-file')[0];
            var file = fileInput && fileInput.files ? fileInput.files[0] : null;
            if (!file) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Select a Logo',
                        text: 'Please choose or drag & drop a new picture before clicking Save.',
                        confirmButtonColor: '#007bff'
                    });
                } else {
                    say($msg, false, 'Choose a picture first.');
                }
                return;
            }

            if (window.Swal) {
                Swal.fire({
                    title: 'Saving Logo...',
                    text: 'Uploading image and applying changes. Please wait...',
                    allowOutsideClick: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });
            }

            $row.find('.cfg-save, .cfg-reset, input').prop('disabled', true);
            $btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');
            var fd = new FormData(); fd.append('key', key); fd.append('file', file);
            req = $.ajax({ url: base + 'saveGeneralSetting', type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json' });
        } else {
            $row.find('.cfg-save, .cfg-reset, input').prop('disabled', true);
            $btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');
            req = $.ajax({ url: base + 'saveGeneralSetting', type: 'POST', data: { key: key, value: $row.find('.cfg-input').val() }, dataType: 'json' });
        }

        req.done(function (r) {
            applyState($row, r);
            $row.find('.cfg-save').removeClass('btn-success').addClass('btn-primary');
            say($msg, true, r.message);
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved Successfully!',
                    text: r.message || 'The logo setting has been updated.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true
                });
            }
        }).fail(function (xhr) {
            var msg = errText(xhr);
            say($msg, false, msg);
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: msg,
                    confirmButtonColor: '#d33'
                });
            }
        }).always(function () {
            $row.find('.cfg-save, .cfg-reset, input').prop('disabled', false);
            $btn.html(originalBtnHtml);
        });
    });

    $(document).on('click', '.cfg-reset', function () {
        var $row = $(this).closest('.cfg-row'), key = $row.data('key'), type = $row.data('type'), $msg = $row.find('.cfg-msg');
        var label = $row.find('.cfg-label').text().replace('changed', '').trim();
        function go() {
            var $btn = $row.find('.cfg-reset').prop('disabled', true);
            if (window.Swal) {
                Swal.fire({
                    title: 'Resetting to Default...',
                    text: 'Restoring ' + label + ' to original default picture.',
                    allowOutsideClick: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });
            }
            $.ajax({ url: base + 'resetGeneralSetting', type: 'POST', data: { key: key }, dataType: 'json' })
                .done(function (r) {
                    applyState($row, r);
                    say($msg, true, r.message);
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Reset to Default!',
                            text: (label || 'Setting') + ' restored to original default picture.',
                            confirmButtonColor: '#007bff',
                            confirmButtonText: 'OK',
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }
                })
                .fail(function (xhr) {
                    var msg = errText(xhr);
                    say($msg, false, msg);
                    if (window.Swal) {
                        Swal.fire({ icon: 'error', title: 'Reset Failed', text: msg, confirmButtonColor: '#d33' });
                    }
                })
                .always(function () {
                    $btn.prop('disabled', false);
                });
        }
        if (window.Swal) {
            Swal.fire({
                title: 'Reset to Default?',
                text: 'Your custom uploaded image for "' + label + '" will be removed and restored to the system default picture.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-undo mr-1"></i> Yes, reset to default',
                cancelButtonText: 'Cancel'
            }).then(function (res) {
                if (res.isConfirmed) { go(); }
            });
        } else if (confirm('Back to the default for ' + label + '?')) {
            go();
        }
    });

    // ---- Dependent Configuration: parent dropdown -> child values
    function depReset() { dep.editId = 0; $('#depName, #depCode').val(''); $('#depSave').text('Add'); $('#depCancel').hide(); }
    function loadParents() {
        $('#depParent').html('<option value="">Select…</option>');
        $('#depTable tbody').html('<tr><td colspan="3" class="text-muted">Choose a parent to see its values.</td></tr>');
        dep.state = 1; $('#depTabs a').removeClass('active').first().addClass('active'); $('#depCntActive, #depCntInactive').text('0');
        depReset(); say($('#depMsg'), true, '');
        $.getJSON(base + 'dependentList', { category: dep.category }).done(function (r) {
            $('#depParentLabel').text(r.parentLabel);
            $('#depCodeBox, #depCodeHead').toggle(!!r.hasCode);
            r.parents.forEach(function (p) { $('#depParent').append($('<option>').val(p.id).text(p.name)); });
            var last = store.get('cfgParent_' + dep.category);
            if (last && $('#depParent option[value="' + last + '"]').length) { $('#depParent').val(last); loadItems(); }
        }).fail(function (xhr) { say($('#depMsg'), false, errText(xhr)); });
    }
    var emptyRow = '<tr><td colspan="3" class="text-muted">Choose a parent to see its values.</td></tr>';
    dep.state = 1; dep.items = []; dep.counts = { active: 0, inactive: 0 }; dep.hasCode = false;
    function renderItems() {
        $('#depCntActive').text(dep.counts.active); $('#depCntInactive').text(dep.counts.inactive);
        var $tb = $('#depTable tbody').empty();
        var rows = dep.items.filter(function (it) { return (+it.active) === dep.state; });
        if (!rows.length) { $tb.append('<tr><td colspan="3" class="text-muted">' + (dep.state ? 'No active values.' : 'No inactive values.') + '</td></tr>'); return; }
        rows.forEach(function (it) {
            var on = (+it.active) === 1, $tr = $('<tr>'), $a = $('<td class="text-nowrap">');
            $a.append($('<button type="button" class="btn btn-outline-primary btn-xs dep-edit mr-1">Edit</button>').data('item', it));
            $a.append($('<button type="button" class="btn btn-xs dep-toggle ' + (on ? 'btn-outline-danger' : 'btn-outline-success') + '"></button>').text(on ? 'Deactivate' : 'Activate').data('item', it));
            $tr.append($a).append($('<td>').text(it.name));
            if (dep.hasCode) { $tr.append($('<td>').text(it.code || '')); }
            $tb.append($tr);
        });
    }
    function loadItems() {
        var parent = $('#depParent').val();
        if (!parent) { dep.items = []; dep.counts = { active: 0, inactive: 0 }; $('#depCntActive, #depCntInactive').text('0'); $('#depTable tbody').html(emptyRow); return; }
        store.set('cfgParent_' + dep.category, parent);
        $.getJSON(base + 'dependentList', { category: dep.category, parent: parent }).done(function (r) {
            dep.items = r.items; dep.hasCode = !!r.hasCode;
            dep.counts = r.counts || { active: r.items.length, inactive: 0 };
            renderItems();
        });
    }
    $('#depTabs').on('click', 'a', function (e) {
        e.preventDefault();
        dep.state = +$(this).data('state');
        $('#depTabs a').removeClass('active'); $(this).addClass('active');
        renderItems();
    });
    $(document).on('click', '.dep-toggle', function () {
        var it = $(this).data('item'), turnOn = (+it.active) !== 1;
        function go() {
            $.ajax({ url: base + 'setDependentStatus', type: 'POST', dataType: 'json', data: { category: dep.category, id: it.id, active: turnOn ? 1 : 0 } })
                .done(function (r) { say($('#depMsg'), true, r.message); loadItems(); })
                .fail(function (xhr) { say($('#depMsg'), false, errText(xhr)); });
        }
        if (turnOn) { go(); return; }
        if (window.Swal) {
            Swal.fire({ title: 'Deactivate "' + it.name + '"?', text: 'It will no longer be offered when choosing a value for a new record. Existing records keep it.', icon: 'question', showCancelButton: true, confirmButtonText: 'Yes, deactivate' })
                .then(function (res) { if (res.isConfirmed) { go(); } });
        } else if (confirm('Deactivate "' + it.name + '"?')) { go(); }
    });
    $('#depParent').on('change', function () { depReset(); loadItems(); });
    $(document).on('click', '.dep-edit', function () {
        var it = $(this).data('item');
        dep.editId = it.id; $('#depName').val(it.name); $('#depCode').val(it.code || ''); $('#depSave').text('Update'); $('#depCancel').show(); $('#depName').focus();
    });
    $('#depCancel').on('click', depReset);
    $('#depSave').on('click', function () {
        var $btn = $(this); $btn.prop('disabled', true);
        $.ajax({ url: base + 'saveDependent', type: 'POST', dataType: 'json',
            data: { category: dep.category, parent: $('#depParent').val(), id: dep.editId, name: $('#depName').val(), code: $('#depCode').val() } })
            .done(function (r) { say($('#depMsg'), true, r.message); depReset(); loadItems(); })
            .fail(function (xhr) { say($('#depMsg'), false, errText(xhr)); })
            .always(function () { $btn.prop('disabled', false); });
    });

    // ---- start: restore the last view (or General > Branding)
    mode = store.get('cfgMode') === 'dependent' ? 'dependent' : 'normal';
    $('#cfgDependent').prop('checked', mode === 'dependent');
    fill(store.get('cfgLast_' + mode) || (mode === 'normal' ? 'g:branding' : 'd:district'));
    show();
    $(function () {
        initDropify();
    });
})();
</script>

