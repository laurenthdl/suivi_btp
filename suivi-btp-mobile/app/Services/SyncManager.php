<?php

namespace App\Services;

class SyncManager
{
    protected static array $storage = [];
    protected bool $online = true;

    public function setOnline(bool $online): void
    {
        $this->online = $online;
    }

    public function isOnline(): bool
    {
        return $this->online;
    }

    public function savePending(string $type, array $data): void
    {
        $key = "pending_{$type}";
        if (!isset(self::$storage[$key])) {
            self::$storage[$key] = [];
        }

        $item = array_merge($data, [
            '_timestamp' => time(),
            '_id' => uniqid('', true),
        ]);

        self::$storage[$key][] = $item;
    }

    public function getPending(): array
    {
        $items = [];
        foreach (['pointages', 'consos'] as $type) {
            $key = "pending_{$type}";
            if (isset(self::$storage[$key])) {
                foreach (self::$storage[$key] as $item) {
                    $items[] = array_merge($item, [
                        '_type' => $type,
                        '_typeLabel' => $type === 'pointages' ? 'Pointage' : 'Consommation',
                    ]);
                }
            }
        }

        usort($items, fn (array $a, array $b): int => $b['_timestamp'] <=> $a['_timestamp']);
        return $items;
    }

    public function countPending(): int
    {
        $count = 0;
        foreach (['pointages', 'consos'] as $type) {
            $key = "pending_{$type}";
            $count += count(self::$storage[$key] ?? []);
        }
        return $count;
    }

    public function clearPending(string $type, string $id): void
    {
        $key = "pending_{$type}";
        if (isset(self::$storage[$key])) {
            self::$storage[$key] = array_values(array_filter(
                self::$storage[$key],
                fn (array $item): bool => ($item['_id'] ?? null) !== $id
            ));
        }
    }

    /**
     * Synchronise tous les items en attente via la callback $sender
     * Retourne [success => int, failed => int]
     */
    public function syncAll(callable $sender): array
    {
        $success = 0;
        $failed = 0;
        $items = $this->getPending();

        foreach ($items as $item) {
            try {
                $result = $sender($item);
                if ($result === true || (is_array($result) && !isset($result['error']))) {
                    $this->clearPending($item['_type'], $item['_id']);
                    $success++;
                } else {
                    $failed++;
                }
            } catch (\Exception) {
                $failed++;
            }
        }

        return ['success' => $success, 'failed' => $failed];
    }

    public static function reset(): void
    {
        self::$storage = [];
    }
}
