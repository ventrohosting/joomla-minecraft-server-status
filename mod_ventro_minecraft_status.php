<?php

/**
 * @package     Ventrohosting.Module
 * @subpackage  mod_ventro_minecraft_status
 * @copyright   (C) 2026 VentroHosting
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Ventrohosting\Module\MinecraftStatus\Site\Helper\StatusHelper;

$address = StatusHelper::cleanAddress((string) $params->get('address', ''));
$status  = null;

if ($address !== '' && !$params->get('badge', 0)) {
    $status = StatusHelper::fetch($address);
}

require ModuleHelper::getLayoutPath('mod_ventro_minecraft_status', $params->get('layout', 'default'));
