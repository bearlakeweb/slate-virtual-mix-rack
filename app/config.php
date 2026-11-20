<?php
/**
 * Runtime configuration loader for Slate Virtual Mix Rack.
 *
 * Reads settings from %LOCALAPPDATA%/Slate Virtual Mix Rack/config.json. Returns
 * compiled defaults when the file is missing or malformed.
 */

declare(strict_types=1);

namespace SlateVirtualMix\Config;

const CONFIG_DIR     = "Slate Virtual Mix Rack";
const CONFIG_FILE    = "config.json";
const SCHEMA_VERSION = 1;

final class Settings
{
    public bool   $autoUpdate    = true;
    public bool   $telemetry     = false;
    public float  $uiScale       = 1.0;
    public string $logLevel      = "debug";
    public int    $maxLogBytes   = 4194304;
    public string $updateChannel = "beta";
}

function config_path(): string
{
    $base = getenv("LOCALAPPDATA") ?: sys_get_temp_dir();
    return $base . DIRECTORY_SEPARATOR . CONFIG_DIR . DIRECTORY_SEPARATOR . CONFIG_FILE;
}

function load(): Settings
{
    $path = config_path();
    if (!is_readable($path)) {
        return new Settings();
    }
    $raw = file_get_contents($path);
    if ($raw === false) {
        return new Settings();
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return new Settings();
    }
    $s = new Settings();
    foreach ($data as $key => $value) {
        if (property_exists($s, $key)) {
            $s->$key = $value;
        }
    }
    return $s;
}

function save(Settings $s): void
{
    $path = config_path();
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, json_encode($s, JSON_PRETTY_PRINT));
}
