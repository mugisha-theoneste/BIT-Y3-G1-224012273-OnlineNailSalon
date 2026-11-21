<?php
// app/Controllers/PriceListController.php -- public price list.
// The page works without JavaScript (server-rendered, ?q= search). JavaScript adds live search.

class PriceListController {
    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        if (text_length($q) > 100) {
            $q = '';
        }
        render('services/price-list', [
            'services' => (new Service())->search($q),
            'q'        => $q,
            'scripts'  => ['js/live-search.js'],
        ], 'Price list');
    }
}
