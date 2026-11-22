<?php

/**
 * Minimal .env loader: reads KEY=VALUE lines from the project root .env file.
 */
class Env
{
    private static $loadedValues = null;

    public static function get(string $variableName, $defaultValue = null)
    {
        if (self::$loadedValues === null) {
            self::load(dirname(__DIR__) . '/.env');
        }
        $environmentValue = getenv($variableName);
        if ($environmentValue !== false) {
            return $environmentValue;
        }
        return self::$loadedValues[$variableName] ?? $defaultValue;
    }

    private static function load(string $envFilePath): void
    {
        self::$loadedValues = [];
        if (!is_readable($envFilePath)) {
            return;
        }
        foreach (file($envFilePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $envLine) {
            $trimmedLine = trim($envLine);
            if ($trimmedLine === '' || $trimmedLine[0] === '#' || strpos($trimmedLine, '=') === false) {
                continue;
            }
            [$variableName, $variableValue] = array_map('trim', explode('=', $trimmedLine, 2));
            $valueLength = strlen($variableValue);
            if ($valueLength >= 2 && ($variableValue[0] === '"' || $variableValue[0] === "'") && $variableValue[$valueLength - 1] === $variableValue[0]) {
                $variableValue = substr($variableValue, 1, -1);
            }
            self::$loadedValues[$variableName] = $variableValue;
        }
    }
}
