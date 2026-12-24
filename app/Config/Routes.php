<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Restrict locale-prefixed routes to active locales.
$routes->useSupportedLocalesOnly(true);

// Root URL redirects to the default English homepage.
$routes->get('/', static function () {
    return redirect()->to(site_url('en/'));
});

// Language-prefixed public website routes.
$routes->group('{locale}', static function ($routes) {

    // Homepage
    $routes->get('/', 'Website\Home::index');

    // Visitor analytics event tracking
    $routes->post(
        'analytics/event',
        'Website\Home::recordEvent',
        ['filter' => 'csrf']
    );

    // Consultation request submission
    $routes->post(
        'consultation',
        'Website\Consultation::store',
        ['filter' => 'csrf']
    );

});
