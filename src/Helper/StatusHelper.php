<?php

/**
 * @package     Ventrohosting.Module
 * @subpackage  mod_ventro_minecraft_status
 * @copyright   (C) 2026 VentroHosting
 * @license     GNU General Public License version 2 or later
 */

namespace Ventrohosting\Module\MinecraftStatus\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;
use Joomla\Http\HttpFactory;

/**
 * Asks the free VentroHosting status API for the status of a Java server (cached by the module cache of Joomla).
 */
final class StatusHelper
{
    public const API   = 'https://ventrohosting.com/api/tools/minecraft-status';
    public const BADGE = 'https://ventrohosting.com/badge/';

    /** "host" or "host:port", lower case; empty string if not valid. */
    public static function cleanAddress(string $address): string
    {
        $address = strtolower(trim($address));

        if (!preg_match('/^[a-z0-9]([a-z0-9.\-]{0,251}[a-z0-9])?(:\d{1,5})?$/', $address)) {
            return '';
        }

        if (str_contains($address, ':')) {
            $port = (int) substr((string) strrchr($address, ':'), 1);

            if ($port < 1 || $port > 65535) {
                return '';
            }
        }

        return $address;
    }

    /** Normalised status array, or null when the service is not reachable. */
    public static function fetch(string $address): ?array
    {
        try {
            $response = (new HttpFactory())->getHttp()->get(
                self::API . '?adresse=' . rawurlencode($address),
                ['Accept' => 'application/json', 'User-Agent' => 'mod_ventro_minecraft_status/1.0 (' . Uri::root() . ')'],
                8
            );
            $body = json_decode((string) $response->getBody(), true);
        } catch (\Throwable $e) {
            return null;
        }

        return self::normalise($body);
    }

    /** @param mixed $body decoded API answer */
    public static function normalise($body): ?array
    {
        if (!\is_array($body) || empty($body['ok'])) {
            return null;
        }

        $players = isset($body['players']) && is_numeric($body['players']) ? (int) $body['players'] : null;
        $max     = isset($body['max']) && is_numeric($body['max']) ? (int) $body['max'] : null;
        $lines   = [];

        if (isset($body['motdText']) && \is_string($body['motdText'])) {
            foreach (preg_split('/\R/', $body['motdText']) as $line) {
                $line = trim($line);

                if ($line !== '') {
                    $lines[] = $line;
                }
            }
        }

        return [
            'online'  => !empty($body['online']),
            'players' => $players,
            'max'     => $max,
            'percent' => $players !== null && $max ? min(100, max(0, (int) round($players / $max * 100))) : null,
            'version' => isset($body['version']) && \is_string($body['version']) ? trim((string) preg_replace('/^Requires\s+/i', '', $body['version'])) : '',
            'motd'    => implode("\n", $lines),
        ];
    }

    /** Number with the thousands separator of the given language tag (ext-intl if present). */
    public static function number(int $number, string $tag = 'en-GB'): string
    {
        if (class_exists(\NumberFormatter::class)) {
            $out = (new \NumberFormatter(str_replace('-', '_', $tag), \NumberFormatter::DECIMAL))->format($number);

            if (\is_string($out)) {
                return $out;
            }
        }

        return number_format($number, 0, '.', ',');
    }
}
