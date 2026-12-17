<?php
// Action buttons for the contractor approval page (rendered inside contractors/contractorsView when approve_mode is set).
// Posts to the existing endpoints: contractor/approveContractor, contractor/statuschangeContractor, contractor/RestoreContractor.
$loginType = (int) session()->get('login_type');
if (!in_array($loginType, [1, 2, 3], true)) {
    return;
}

$cid = (int) $contractor['contractor_id'];
$isBlocked = $contractor['blocked_status'] == 1;
$isTerminated = $contractor['terminated_status'] == 1;
$isRejected = $contractor['rejected_status'] == 1;
$canRestore = $isBlocked || $isTerminated || $isRejected;

$defaultValidTo = (!empty($contractor['valid_to']) && strtotime($contractor['valid_to']) && date('Y', strtotime($contractor['valid_to'])) > 1900)
    ? date('Y-m-d', strtotime($contractor['valid_to'])) : date('Y-m-d');
?>
<div class="col-auto">
    <button type="button" id="btnApproveContractor" data-id="<?= $cid ?>"
        class="btn btn-success px-5 py-3 rounded-pill shadow-sm fs-5">Approve</button>
</div>
<div class="col-auto">
    <button type="button" data-id="<?= $cid ?>" data-action="contractorReject" data-label="Reject"
        class="btn btn-danger px-5 py-3 rounded-pill shadow-sm fs-5 act-status">Reject</button>
</div>
<div class="col-auto">
    <button type="button" data-id="<?= $cid ?>" data-action="contractorBlock" data-label="Block"
        class="btn btn-warning px-5 py-3 rounded-pill shadow-sm fs-5 act-status">Block</button>
</div>
<div class="col-auto">
    <button type="button" data-id="<?= $cid ?>" data-action="contractorTerminated" data-label="Terminate"
        class="btn btn-dark px-5 py-3 rounded-pill shadow-sm fs-5 act-status">Terminate</button>
</div>
<?php if ($canRestore): ?>
<div class="col-auto">
    <button type="button" id="btnRestoreContractor" data-id="<?= $cid ?>"
        class="btn btn-primary px-5 py-3 rounded-pill shadow-sm fs-5">Restore</button>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var base = '<?= rtrim(base_url(), '/') ?>/';
    var defaultValidTo = '<?= esc($defaultValidTo, 'js') ?>';
    var listUrl = '<?= site_url('ContractorsApproval?filter=total') ?>';

    function send(url, data, btn) {
        btn.disabled = true;
        $.ajax({ url: base + url, type: 'POST', data: data, dataType: 'json' })
            .done(function (r) {
                Swal.fire({ icon: 'success', title: 'Success', text: (r && r.message) || 'Done.' })
                    .then(function () { window.location.href = listUrl; });
            })
            .fail(function (xhr, textStatus) {
                var msg = xhr.responseJSON && xhr.responseJSON.message;
                if (!msg) {
                    msg = xhr.status
                        ? 'The server returned an unexpected response (HTTP ' + xhr.status + (textStatus === 'parsererror' ? ', not valid JSON' : '') + '). The action may not have been saved.'
                        : 'Could not reach the server. Please check the connection and try again.';
                }
                if (window.console) { console.error('Contractor action failed:', url, xhr.status, textStatus, (xhr.responseText || '').substring(0, 500)); }
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
                btn.disabled = false;
            });
    }

    function dialog(title, confirmText, color, futureOnly, reasonLabel) {
        var d = new Date();
        var today = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        var startValue = (futureOnly && defaultValidTo < today) ? today : defaultValidTo;
        return Swal.fire({
            title: title,
            html: '<label for="apprVt">Valid To Date</label>' +
                  '<input type="date" id="apprVt" class="swal2-input" value="' + startValue + '"' + (futureOnly ? ' min="' + today + '"' : '') + '>' +
                  '<label for="apprRs">' + reasonLabel + '</label>' +
                  '<textarea id="apprRs" class="swal2-textarea" placeholder="' + reasonLabel + '"></textarea>',
            showCancelButton: true,
            confirmButtonColor: color,
            confirmButtonText: confirmText,
            preConfirm: function () {
                var vt = document.getElementById('apprVt').value;
                var rs = document.getElementById('apprRs').value.trim();
                if (!vt || !rs) {
                    Swal.showValidationMessage('Please enter both the Valid To date and the ' + reasonLabel + '.');
                    return false;
                }
                return { validTo: vt, reason: rs };
            }
        });
    }

    var approveBtn = document.getElementById('btnApproveContractor');
    if (approveBtn) {
        approveBtn.addEventListener('click', function () {
            var btn = this, id = btn.getAttribute('data-id');
            dialog('Approve Contractor', 'Approve', '#28a745', true, 'Approval Reason').then(function (res) {
                if (res.isConfirmed) {
                    send('contractor/approveContractor',
                        { contractorId: id, validTo: res.value.validTo, approvalReason: res.value.reason, status: 'Active', action: 'approve' }, btn);
                }
            });
        });
    }

    document.querySelectorAll('.act-status').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-id'), action = btn.getAttribute('data-action'), label = btn.getAttribute('data-label');
            dialog(label + ' Contractor', 'Yes, ' + label, '#d33', false, 'Remarks').then(function (res) {
                if (res.isConfirmed) {
                    send('contractor/statuschangeContractor',
                        { contractorId: id, remarks: res.value.reason, validTo: res.value.validTo, action: action }, btn);
                }
            });
        });
    });

    var restoreBtn = document.getElementById('btnRestoreContractor');
    if (restoreBtn) {
        restoreBtn.addEventListener('click', function () {
            var btn = this, id = btn.getAttribute('data-id');
            dialog('Restore Contractor', 'Restore', '#007bff', false, 'Reason').then(function (res) {
                if (res.isConfirmed) {
                    send('contractor/RestoreContractor',
                        { contractorId: id, Valid_to: res.value.validTo, approvalReason: res.value.reason, action: 'restore' }, btn);
                }
            });
        });
    }
});
</script>
