<?php
/**
* Install OIDC (to get it into the database) and remove SingleSignOn 
* This should be the starting point of a more mature module migration
* script
*/


require __DIR__ . '/bootstrap.php';

$options = getopt('', [ 'config::']);

$app = \Omeka\Mvc\Application::init(
    require __DIR__ . '/application/config/application.config.php'
);
$services = $app->getServiceManager();
$services->get('Omeka\Acl')->allow();


$mm = $services->get('Omeka\ModuleManager');
$m = $mm->getModule('Oidc');
if ($m && $m->getState() === 'not_installed') {
    $mm->install($m);
    echo "Installed Oidc in database\n";
}

$em = $services->get('Omeka\EntityManager');


// SingleSignOn's code is gone, so the ModuleManager can't deactivate or
// uninstall it; remove its row from the module table directly
$sso = $em->find(\Omeka\Entity\Module::class, 'SingleSignOn');
if ($sso) {
    $em->remove($sso);
    $em->flush();
    echo "Removed SingleSignOn module record\n";
}


