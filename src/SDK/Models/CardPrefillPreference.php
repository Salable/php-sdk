<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CardPrefillPreference extends Enum {
    public const NONE = "none";
    public const ALWAYS = "always";
    public const CHOICE = "choice";
}
