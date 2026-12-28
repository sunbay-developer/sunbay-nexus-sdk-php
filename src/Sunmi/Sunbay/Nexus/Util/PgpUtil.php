<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Util;

/**
 * PGP file helper for transaction reports (reference for developers, not used by the client).
 *
 * Calls the gpg executable (GnuPG 2.x) with a temporary isolated keyring, so no PHP extension or
 * Composer package is required. Keys are imported from files and the keyring is always deleted.
 *
 * @author andy.li, kiro
 * @since 2026-12-21
 */
class PgpUtil
{
    private function __construct()
    {
    }

    /**
     * Decrypt a PGP encrypted file.
     *
     * @param string $encryptedPath path of the encrypted file
     * @param string $privateKeyPath path of the armored or binary private key file
     * @param string $outputPath path of the decrypted output file
     * @param string|null $passphrase passphrase of the private key, null if the key has none
     * @throws \RuntimeException if gpg is missing, a file is missing or gpg fails
     */
    public static function decrypt(
        string $encryptedPath,
        string $privateKeyPath,
        string $outputPath,
        ?string $passphrase = null
    ): void {
        self::requireFile($encryptedPath);
        self::requireFile($privateKeyPath);

        self::withHomedir(function (string $home) use ($encryptedPath, $privateKeyPath, $outputPath, $passphrase): void {
            self::runGpg($home, ['--import', $privateKeyPath], $passphrase);
            $args = ['--decrypt', '--output', $outputPath, $encryptedPath];
            self::runGpg($home, $args, $passphrase);
        });
    }

    /**
     * Encrypt a file with a PGP public key.
     *
     * @param string $inputPath path of the file to encrypt
     * @param string $publicKeyPath path of the armored or binary public key file
     * @param string $outputPath path of the encrypted output file
     * @throws \RuntimeException if gpg is missing, a file is missing or gpg fails
     */
    public static function encrypt(string $inputPath, string $publicKeyPath, string $outputPath): void
    {
        self::requireFile($inputPath);
        self::requireFile($publicKeyPath);

        self::withHomedir(function (string $home) use ($inputPath, $publicKeyPath, $outputPath): void {
            self::runGpg($home, [
                '--trust-model', 'always',
                '--recipient-file', $publicKeyPath,
                '--output', $outputPath,
                '--encrypt', $inputPath,
            ], null);
        });
    }

    private static function requireFile(string $path): void
    {
        if (!is_file($path)) {
            throw new \RuntimeException('File not found: ' . $path);
        }
    }

    private static function withHomedir(callable $action): void
    {
        $home = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sunbay-gpg-' . bin2hex(random_bytes(8));
        if (!mkdir($home, 0700)) {
            throw new \RuntimeException('Failed to create temporary gpg home directory');
        }
        try {
            $action($home);
        } finally {
            self::removeDir($home);
        }
    }

    private static function removeDir(string $dir): void
    {
        $items = @scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path) && !is_link($path)) {
                self::removeDir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }

    /**
     * @param string[] $args gpg arguments after the common options
     */
    private static function runGpg(string $home, array $args, ?string $passphrase): void
    {
        $cmd = ['gpg', '--homedir', $home, '--batch', '--yes', '--no-tty'];
        if ($passphrase !== null) {
            array_push($cmd, '--pinentry-mode', 'loopback', '--passphrase-fd', '0');
        }
        $cmd = array_merge($cmd, $args);

        $process = @proc_open(
            $cmd,
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes
        );
        if (!is_resource($process)) {
            throw new \RuntimeException('Failed to start gpg. Make sure GnuPG 2.x is installed and on PATH');
        }

        if ($passphrase !== null) {
            fwrite($pipes[0], $passphrase . "\n");
        }
        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($process);

        if ($exit !== 0) {
            if ($exit === 127) {
                throw new \RuntimeException('gpg executable not found. Make sure GnuPG 2.x is installed and on PATH');
            }
            throw new \RuntimeException(sprintf('gpg failed with exit code %d: %s', $exit, trim((string) $stderr)));
        }
    }
}
