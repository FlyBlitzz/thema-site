<?php

declare(strict_types=1);

namespace Carouselck\Detection\Cache;

use Psr\SimpleCache\InvalidArgumentException;

class CacheInvalidArgumentException extends CacheException implements InvalidArgumentException
{
}
