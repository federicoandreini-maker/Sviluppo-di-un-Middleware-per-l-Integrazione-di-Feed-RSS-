<?php
// Impostiamo l'header per rispondere in formato JSON
header('Content-Type: application/json');

// URL dei feed scelti
$feeds = [
    "ANSA Politica" => "https://www.ansa.it/sito/notizie/politica/politica_rss.xml",
    "Gazzetta Ufficiale" => "https://www.gazzettaufficiale.it/rss/Sg"
];

$results = [];

foreach ($feeds as $source => $url) {
    // Gestione Errori con @ per sopprimere i warning e gestione timeout
    $content = @file_get_contents($url);
    
    if ($content === false) {
        $results[] = [
            "sorgente" => $source,
            "errore" => "Servizio momentaneamente non disponibile"
        ];
        continue;
    }

    // Parsing dell'XML
    $xml = simplexml_load_string($content);
    $items = [];

    if ($xml) {
        foreach ($xml->channel->item as $item) {
            $items[] = [
                "titolo" => (string)$item->title,
                "link" => (string)$item->link,
                "data" => (string)$item->pubDate
            ];
        }
        $results[] = [
            "sorgente" => $source,
            "notizie" => array_slice($items, 0, 5) // Prendiamo le ultime 5
        ];
    }
}

echo json_encode($results);
?>