<?php

namespace App\Services\Environment;

use RuntimeException;

class EnvUpdater {
    public function __construct(
        private readonly string $path,
    ) {}

    public static function for(?string $path = null): self {
        $resolved = $path ?? base_path('.env');

        if ($resolved === '') {
            throw new RuntimeException('The path to the .env file is not configured.');
        }

        return new self($resolved);
    }

    /**
     * @param  array<string, string>  $values
     */
    public function update(array $values): void {
        $directory = dirname($this->path);

        if (!is_dir($directory)) {
            throw new RuntimeException(sprintf('The directory for the .env file does not exist: %s', $directory));
        }

        $contents = is_file($this->path) ? file_get_contents($this->path) : '';

        if ($contents === false) {
            throw new RuntimeException(sprintf('Unable to read the .env file at %s.', $this->path));
        }

        foreach ($values as $key => $value) {
            $contents = $this->replaceOrAppendLine($contents, $key, $value);
        }

        if (file_put_contents($this->path, $contents, LOCK_EX) === false) {
            throw new RuntimeException(sprintf('Unable to write updates to the .env file at %s.', $this->path));
        }
    }

    public function path(): string {
        return $this->path;
    }

    private function replaceOrAppendLine(string $contents, string $key, string $value): string {
        $escapedValue = str_replace('"', '\\"', $value);
        $line = sprintf('%s="%s"', $key, $escapedValue);
        $pattern = '/^' . preg_quote($key, '/') . '=.*/m';

        if ($contents === '') {
            return $line . PHP_EOL;
        }

        if (preg_match($pattern, $contents) === 1) {
            $updated = preg_replace($pattern, $line, $contents, limit: 1);

            if ($updated === null) {
                throw new RuntimeException(sprintf('Unable to update the %s value in the .env file.', $key));
            }

            return $updated;
        }

        return rtrim($contents) . PHP_EOL . $line . PHP_EOL;
    }
}
