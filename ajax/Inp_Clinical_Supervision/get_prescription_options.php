<?php
// get_prescription_options.php
// -----------------------------------------------------------
// Called via AJAX (jQuery.load())
// Must return only HTML <option>…</option> lines—no JSON, no extra tags.
// -----------------------------------------------------------

require_once("../../config/functions.php"); // loads $conn, session, etc.

// 1) Disable PHP error display (so no stray HTML is output)
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

// 2) Read + validate GET parameters
$appidParam     = trim($_GET['application_id']   ?? '');
$orgidParam     = trim($_GET['org_id']           ?? '');
$treatmentParam = trim($_GET['treatment_type']   ?? '');

if ($appidParam === '' || $orgidParam === '' || $treatmentParam === '') {
    echo '<option disabled value="">-- No items available --</option>';
    exit;
}

$appId     = mysqli_real_escape_string($conn, $appidParam);
$orgId     = intval($orgidParam);
$treatment = strtolower($treatmentParam);

// 3) Branch on treatment_type
if ($treatment === 'medicines') {
    // a) Query distinct medicine_name from inp_prescription_list
    $sql = "
      SELECT DISTINCT medicine_name
      FROM inp_prescription_list
      WHERE application_id = '{$appId}'
        AND org_id         = '{$orgId}'
        AND status1        = '1'
      ORDER BY medicine_name ASC
    ";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        echo '<option disabled value="">-- Error loading medicines --</option>';
        exit;
    }
    if (mysqli_num_rows($res) === 0) {
        echo '<option disabled value="">-- No medicines found --</option>';
        exit;
    }

   $medicineNames = [];

while ($row = mysqli_fetch_assoc($res)) {
    $medParts = explode(',', $row['medicine_name']); // Split by comma
    foreach ($medParts as $med) {
        $cleanMed = trim($med);
        if (!empty($cleanMed)) {
            $medicineNames[] = $cleanMed;
        }
    }
}

// Remove duplicates
$uniqueMedicineNames = array_unique($medicineNames);
sort($uniqueMedicineNames); // Optional: sort alphabetically

foreach ($uniqueMedicineNames as $medName) {
    $mn = htmlspecialchars($medName, ENT_QUOTES, 'UTF-8');
    echo "<option value=\"{$mn}\">{$mn}</option>\n";
}

    exit;

} elseif ($treatment === 'investigations') {
    // b) Query distinct test_name from inp_investigations
    $sql = "
      SELECT DISTINCT t.test_id,
                      t.test_name
      FROM inp_investigations ii
      INNER JOIN tests t
        ON ii.test_name = t.test_id
      WHERE ii.application_id = '{$appId}'
        AND ii.org_id         = '{$orgId}'
        AND ii.status1        = '1'
      ORDER BY t.test_name ASC

    ";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        echo '<option disabled value="">-- Error loading investigations --</option>';
        exit;
    }
    if (mysqli_num_rows($res) === 0) {
        echo '<option disabled value="">-- No investigations found --</option>';
        exit;
    }

//    $testNames = [];

// while ($row = mysqli_fetch_assoc($res)) {
//     $testParts = explode(',', $row['test_name']); // Split by comma
//     foreach ($testParts as $test) {
//         $cleanTest = trim($test);
//         if (!empty($cleanTest)) {
//             $testNames[] = $cleanTest;
//         }
//     }
// }

// // Remove duplicates
// $uniqueTestNames = array_unique($testNames);
// sort($uniqueTestNames); // Optional: sort alphabetically

// foreach ($uniqueTestNames as $testName) {
//     $tn = htmlspecialchars($testName, ENT_QUOTES, 'UTF-8');
//     echo "<option value=\"{$tn}\">{$tn}</option>\n";
// }
 while ($row = mysqli_fetch_assoc($res)) {
        $pid = intval($row['test_id']);
        $pname = htmlspecialchars($row['test_name'], ENT_QUOTES, 'UTF-8');
        echo "<option value=\"{$pid}\">{$pname}</option>\n";
    }
    exit;

} elseif ($treatment === 'procedures') {
    // c) Query distinct procedure_id from inp_patient_procedures, join to inp_procedures
    $sql = "
      SELECT DISTINCT p.procedure_id,
                      p.procedure_name
      FROM inp_patient_procedures pp
      INNER JOIN inp_procedures p
        ON pp.procedure_id = p.procedure_id
      WHERE pp.application_id = '{$appId}'
        AND pp.org_id         = '{$orgId}'
        AND pp.status1        = '1'
      ORDER BY p.procedure_name ASC
    ";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        echo '<option disabled value="">-- Error loading procedures --</option>';
        exit;
    }
    if (mysqli_num_rows($res) === 0) {
        echo '<option disabled value="">-- No procedures found --</option>';
        exit;
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $pid = intval($row['procedure_id']);
        $pname = htmlspecialchars($row['procedure_name'], ENT_QUOTES, 'UTF-8');
        echo "<option value=\"{$pid}\">{$pname}</option>\n";
    }
    exit;

} else {
    // d) treatment_type is neither “medicines” nor “investigations” nor “procedures”
    echo '<option disabled value="">-- No items for this treatment type --</option>';
    exit;
}
