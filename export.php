
<?php

require __DIR__ . "/includes/storage.php";

$events = loadEvents();

// Sort events by date
usort($events, fn (array $a, array $b) => $a["date"] <=> $b["date"]);

// Download headers
header("Content-Type: text/csv; charset=utf-8");
header('Content-Disposition: attachment; filename="events-' . date("Y-m-d") . '.csv"');

// Open output stream
$out = fopen("php://output", "w");

// Help Excel read UTF-8 correctly
fwrite($out, "\xEF\xBB\xBF");

// CSV header row
fputcsv($out, ["ID", "Title", "Category", "Date", "Place", "Seats", "Email"]);

// Export every event
foreach ($events as $ev) {
    fputcsv($out, [
        $ev["id"],
        $ev["title"],
        $ev["category"],
        $ev["date"],
        $ev["place"],
        $ev["seats"],
        $ev["email"]
    ]);
}

fclose($out);
exit;
