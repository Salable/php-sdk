<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CancellationTiming extends Enum {
    public const NOW = "now";
    public const END = "end";
}
