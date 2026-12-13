<?php
declare(strict_types=1);

final class LoginRateLimitException extends RuntimeException
{
    public function __construct(public readonly int $retryAfter)
    {
        parent::__construct('Too many login attempts');
    }
}

function verifyLoginForAccount(?Usuario $account, callable $verify, ?int $now = null): ?Usuario
{
    if ($account === null) {

        $verify();
        return null;
    }
    return verifyLoginWithLimit('account:' . $account->getId(), $verify, $now);
}

function verifyLoginWithLimit(string $email, callable $verify, ?int $now = null): mixed
{
    $now ??= time();
    $directory = sys_get_temp_dir() . '/inside-lab-' . substr(hash('sha256', dirname(__DIR__, 2)), 0, 16);
    $file = getenv('APP_LOGIN_RATE_FILE') ?: $directory . '/login-rate.json';
    $directory = dirname($file);
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Login rate storage unavailable');
    }
    if (is_link($directory) || is_link($file) || (fileperms($directory) & 077) !== 0) {
        throw new RuntimeException('Login rate storage unavailable');
    }
    $handle = @fopen($file, 'c+');
    if ($handle === false) throw new RuntimeException('Login rate storage unavailable');
    try {
        if (!@chmod($file, 0600) || !flock($handle, LOCK_EX)) {
            throw new RuntimeException('Login rate storage unavailable');
        }
        if (fstat($handle)['size'] > 262144) throw new RuntimeException('Invalid login rate storage');
        $raw = stream_get_contents($handle);
        try {
            $state = $raw === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Invalid login rate storage', 0, $exception);
        }
        if (!is_array($state)) throw new RuntimeException('Invalid login rate storage');
        foreach ($state as $key => $entry) {
            if (!is_array($entry) || !isset($entry['first'], $entry['failures'], $entry['blocked_until'])
                || !is_int($entry['first']) || !is_int($entry['failures']) || !is_int($entry['blocked_until'])) {
                throw new RuntimeException('Invalid login rate storage');
            }
            if ($now >= max($entry['first'] + 300, $entry['blocked_until'])) unset($state[$key]);
        }
        $key = hash('sha256', mb_strtolower(trim($email), 'UTF-8'));
        $entry = $state[$key] ?? ['first' => $now, 'failures' => 0, 'blocked_until' => 0];
        if ($entry['blocked_until'] > $now) {
            throw new LoginRateLimitException($entry['blocked_until'] - $now);
        }
        if (!isset($state[$key]) && count($state) >= 1000) {
            throw new RuntimeException('Login rate storage capacity reached');
        }

        $user = $verify();
        if ($user !== null && $user !== false) {
            unset($state[$key]);
        } else {
            $entry['failures']++;
            if ($entry['failures'] >= 5) $entry['blocked_until'] = $now + 300;
            $state[$key] = $entry;
        }
        $json = json_encode($state, JSON_THROW_ON_ERROR);
        rewind($handle);
        if (fwrite($handle, $json) !== strlen($json) || !ftruncate($handle, strlen($json)) || !fflush($handle)) {
            throw new RuntimeException('Login rate storage write failed');
        }
        return $user;
    } finally {
        fclose($handle);
    }
}
