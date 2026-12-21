<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Enum;

class TokenResetBehaviour extends Enum {
    public const RESET = "reset";
    public const ACCUMULATE = "accumulate";
}
