<?php

protected static function booted(): void
{
    static::deleted(fn (Photo $photo) => Storage::disk('public')->delete($photo->path));
}
