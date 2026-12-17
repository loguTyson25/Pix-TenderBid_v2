<?php
// Contractor approval page: shows the same Contractor Details layout as the view page (contractors/contractorsView)
// plus the Approve / Reject / Block / Terminate (and Restore) actions from contractors/approve_actions.
echo view('contractors/contractorsView', ['approve_mode' => true]);
