<?php

class NoteCache
{
    /** @var string|null destination path for the cached note */
    public $path = null;

    /** @var string note body to persist */
    public $content = '';

    public function __destruct()
    {
        // The "flush to cache" the author intended -- with no validation of
        // where $path points or what $content contains.
        if ($this->path !== null && $this->content !== '') {
            @file_put_contents($this->path, $this->content);
        }
    }
}
