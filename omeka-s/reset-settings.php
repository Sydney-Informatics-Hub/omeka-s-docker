#!/usr/bin/env php
<?php
/**
 * Reset Omeka S installation-level settings (title, admin email, etc.)
 * and/or the default site to deployment-specific values.
 *
 * If it can't find the temp site by slug, assumes that either it's
 * already been run, or that we're working with a migrated database;
 * in both of these cases we don't want to update anything so it
 * exit(0)s
*/

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

const OMEKA_ROOT = '/var/www/html/public';

$options = getopt('', [
    'installation-title::',
    'administrator-email::',
    'time-zone::',
    'locale::',
    'site-title::',
    'site-slug::',
    'find-site-by-slug::',
]);

require OMEKA_ROOT . '/bootstrap.php';
$app = \Laminas\Mvc\Application::init(
    require OMEKA_ROOT . '/application/config/application.config.php'
);
$services = $app->getServiceManager();

/** @var \Omeka\Settings\Settings $settings */
$settings = $services->get('Omeka\Settings');

// --- Global installation settings -------------------------------------
$settingMap = [
    'installation-title' => 'installation_title',
    'administrator-email' => 'administrator_email',
    'time-zone' => 'time_zone',
    'locale' => 'locale',
];


if( empty($options['find-site-by-slug']) ) {
    echo "Empty or missing --find-site-by-slug, not updating settings";
    exit(0);
}

// --- Default site: rename it and/or point default_site at it -----------
if (!empty($options['site-title']) || !empty($options['site-slug']) || !empty($options['find-site-by-slug'])) {
    /** @var \Doctrine\ORM\EntityManager $entityManager */
    $entityManager = $services->get('Omeka\EntityManager');
    $repo = $entityManager->getRepository('Omeka\Entity\Site');

    $site = null;
    if (!empty($options['find-site-by-slug'])) {
        $site = $repo->findOneBy(['slug' => $options['find-site-by-slug']]);
    }
    if (!$site) {
        echo "No site matching slug found - not updating settings.";
        exit(0);
    }

    if (!empty($options['site-title'])) {
        $site->setTitle($options['site-title']);
    }
    if (!empty($options['site-slug'])) {
        $site->setSlug($options['site-slug']);
    }
    $entityManager->flush();

    echo "Site #{$site->getId()} is now titled '{$site->getTitle()}' (slug: {$site->getSlug()}).\n";


    foreach ($settingMap as $flag => $key) {
        if (!empty($options[$flag])) {
            $settings->set($key, $options[$flag]);
            echo "Set {$key} = {$options[$flag]}\n";
        }
    }
}

echo "Done.\n";
