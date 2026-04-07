<?php
declare(strict_types=1);

class SimpleCache {

    private array $cache = [];

    public function set($key, $value, $ttl = null) {
        $this->cache[$key] = $value;
        return true;
    }

    public function get($key, $default = null) {
        return $this->cache[$key] ?? $default;
    }

    public function delete($key) {
        unset($this->cache[$key]);
        return true;
    }

    public function clear() {
        $this->cache = [];
        return true;
    }

    public function has($key) {
        return isset($this->cache[$key]);
    }

    public function setMultiple($values, $ttl = null) {
        foreach ($values as $key => $value) {
            $this->cache[$key] = $value;
        }
        return true;
    }

    public function getMultiple($keys, $default = null) {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->cache[$key] ?? $default;
        }
        return $result;
    }

    public function deleteMultiple($keys) {
        foreach ($keys as $key) {
            unset($this->cache[$key]);
        }
        return true;
    }
}