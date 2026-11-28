<?php

/**
 * @package     Ventrohosting.Module
 * @subpackage  mod_ventro_minecraft_status
 * @copyright   (C) 2026 VentroHosting
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Ventrohosting\Module\MinecraftStatus\Site\Helper\StatusHelper;

/** @var \Joomla\Registry\Registry $params */
/** @var string $address */
/** @var array|null $status */

if ($address === '') {
    return;
}

$name = trim((string) $params->get('name', '')) ?: $address;
?>
<div class="mod-ventro-mcstatus">
<?php if ($params->get('badge', 0)) : ?>
    <img src="<?php echo htmlspecialchars(StatusHelper::BADGE . rawurlencode($address) . '.svg', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars(Text::sprintf('MOD_VENTRO_MINECRAFT_STATUS_BADGE_ALT', $name), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="max-width:100%;height:auto">
<?php elseif ($status === null) : ?>
    <p><strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>: <?php echo Text::_('MOD_VENTRO_MINECRAFT_STATUS_UNAVAILABLE'); ?></p>
<?php else : ?>
    <p>
        <span class="badge <?php echo $status['online'] ? 'bg-success' : 'bg-danger'; ?>"><?php echo Text::_($status['online'] ? 'MOD_VENTRO_MINECRAFT_STATUS_ONLINE' : 'MOD_VENTRO_MINECRAFT_STATUS_OFFLINE'); ?></span>
        <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>
    </p>
    <?php if ($status['online']) : ?>
        <p class="small text-muted">
            <?php if ($status['players'] !== null) : ?>
                <?php echo Text::sprintf('MOD_VENTRO_MINECRAFT_STATUS_PLAYERS', number_format($status['players']), $status['max'] !== null ? number_format($status['max']) : '?'); ?>
            <?php endif; ?>
            <?php if ($status['version'] !== '') : ?>
                &middot; <?php echo Text::sprintf('MOD_VENTRO_MINECRAFT_STATUS_VERSION', htmlspecialchars($status['version'], ENT_QUOTES, 'UTF-8')); ?>
            <?php endif; ?>
        </p>
        <?php if ($params->get('show_motd', 1) && $status['motd'] !== '') : ?>
            <p class="small" style="font-family:monospace;white-space:pre-wrap"><?php echo htmlspecialchars($status['motd'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
<?php if ($params->get('credit', 0)) : ?>
    <p class="small"><a href="https://ventrohosting.com/tools/minecraft-server-status" target="_blank" rel="noopener"><?php echo Text::_('MOD_VENTRO_MINECRAFT_STATUS_CREDIT_TEXT'); ?></a></p>
<?php endif; ?>
</div>
