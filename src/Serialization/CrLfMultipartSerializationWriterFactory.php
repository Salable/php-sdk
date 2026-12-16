<?php

declare(strict_types=1);

namespace Salable\Serialization;

use InvalidArgumentException;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriterFactory;

final class CrLfMultipartSerializationWriterFactory implements SerializationWriterFactory
{
    public function getSerializationWriter(string $contentType): SerializationWriter
    {
        $type = explode(';', $contentType)[0];
        if (strcasecmp($this->getValidContentType(), $type) !== 0) {
            throw new InvalidArgumentException("Expected {$this->getValidContentType()} as content type {$contentType} given.");
        }

        return new CrLfMultipartSerializationWriter();
    }

    public function getValidContentType(): string
    {
        return 'multipart/form-data';
    }
}
