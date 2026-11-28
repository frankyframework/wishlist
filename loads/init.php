<?php
use Franky\Core\ObserverManager;
$ObserverManager = new ObserverManager;

include 'util.php';
__bindtextdomain("wishlist", 'wishlist');


if (function_exists('bind_textdomain_codeset')) 
{
    bind_textdomain_codeset("wishlist", 'UTF-8');
}

$ObserverManager->addObserver('login_user','wishlist_completarTareas');

$MyMetatag->setJs("/static/".getCoreConfig('base/debug/cacheversion')."/wishlist/web/js/ajax.wishlist.js");
?>