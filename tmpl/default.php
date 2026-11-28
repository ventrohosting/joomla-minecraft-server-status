<?php

/**
 * @package     Ventrohosting.Module
 * @subpackage  mod_ventro_minecraft_status
 * @copyright   (C) 2026 VentroHosting
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Ventrohosting\Module\MinecraftStatus\Site\Helper\StatusHelper;

/** @var \Joomla\Registry\Registry $params */
/** @var string $address */
/** @var array|null $status */

if ($address === '') {
    return;
}

Factory::getApplication()->getDocument()->getWebAssetManager()->addInlineStyle((string) file_get_contents(__DIR__ . '/status.css'));

$h      = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$name   = trim((string) $params->get('name', '')) ?: $address;
$online = $status !== null && $status['online'];
$tag    = Factory::getApplication()->getLanguage()->getTag();
?>
<?php if ($params->get('badge', 0)) : ?>
    <div class="vmcs-badgewrap"><img class="vmcs-badge" src="<?php echo $h(StatusHelper::BADGE . rawurlencode($address) . '.svg'); ?>" alt="<?php echo $h(Text::sprintf('MOD_VENTRO_MINECRAFT_STATUS_BADGE_ALT', $name)); ?>" loading="lazy"></div>
<?php else : ?>
    <div class="vmcs <?php echo $online ? 'vmcs--online' : 'vmcs--offline'; ?>">
        <div class="vmcs-head">
            <span class="vmcs-dot" aria-hidden="true"></span>
            <span class="vmcs-name"><?php echo $h($name); ?></span>
            <?php if ($status !== null) : ?>
                <span class="vmcs-state"><?php echo Text::_($online ? 'MOD_VENTRO_MINECRAFT_STATUS_ONLINE' : 'MOD_VENTRO_MINECRAFT_STATUS_OFFLINE'); ?></span>
            <?php endif; ?>
        </div>
        <?php if ($status === null) : ?>
            <p class="vmcs-note"><?php echo Text::_('MOD_VENTRO_MINECRAFT_STATUS_UNAVAILABLE'); ?></p>
        <?php elseif ($online) : ?>
            <?php if ($status['players'] !== null) : ?>
                <div class="vmcs-players">
                    <span class="vmcs-count"><b><?php echo $h(StatusHelper::number($status['players'], $tag)); ?></b><?php echo $status['max'] !== null ? ' / ' . $h(StatusHelper::number($status['max'], $tag)) : ''; ?></span>
                    <span class="vmcs-label"><?php echo Text::_('MOD_VENTRO_MINECRAFT_STATUS_PLAYERS_LABEL'); ?></span>
                </div>
                <?php if ($status['percent'] !== null) : ?>
                    <div class="vmcs-bar" role="presentation"><i style="width:<?php echo (int) $status['percent']; ?>%"></i></div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ($status['version'] !== '') : ?>
                <div class="vmcs-meta"><span class="vmcs-chip"><?php echo Text::sprintf('MOD_VENTRO_MINECRAFT_STATUS_VERSION', $h($status['version'])); ?></span></div>
            <?php endif; ?>
            <?php if ($params->get('show_motd', 1) && $status['motd'] !== '') : ?>
                <pre class="vmcs-motd"><?php echo $h($status['motd']); ?></pre>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if ($params->get('credit', 0)) : ?>
    <p class="vmcs-note"><a href="https://ventrohosting.com/tools/minecraft-server-status" target="_blank" rel="noopener"><?php echo Text::_('MOD_VENTRO_MINECRAFT_STATUS_CREDIT_TEXT'); ?></a></p>
<?php endif; ?>
