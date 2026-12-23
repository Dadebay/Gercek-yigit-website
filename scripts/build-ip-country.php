<?php
// Builds inc/ip-country.dat from the free DB-IP "IP to Country Lite" CSV (https://db-ip.com/db/download/ip-to-country-lite).
// Usage: php scripts/build-ip-country.php dbip-country-lite-YYYY-MM.csv
$in = fopen($argv[1] ?? exit("CSV path missing\n"), 'rb');
$records = []; $last = null;
while (($row = fgetcsv($in, null, ',', '"', '')) !== false) {
    if (!filter_var($row[0], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) continue;
    if (!preg_match('/\A[A-Z]{2}\z/', $row[2] ?? '')) exit("Unexpected row: " . implode(',', $row) . "\n");
    if ($row[2] !== $last) $records[] = inet_pton($row[0]) . ($last = $row[2]);
}
$sorted = $records; sort($sorted, SORT_STRING);
if (count($records) < 1000 || $sorted !== $records) exit("CSV is incomplete or not sorted\n");
file_put_contents(__DIR__ . '/../inc/ip-country.dat', implode('', $records));
echo count($records), " ranges written\n";
