<?php

declare(strict_types=1);

namespace Salable\Serialization;

use Microsoft\Kiota\Serialization\Multipart\MultipartSerializationWriter;
use Psr\Http\Message\StreamInterface;
use ReflectionProperty;
use RuntimeException;

/**
 * Kiota's multipart writer ends every line with a bare line feed. RFC 2046
 * requires CRLF for the boundary and part headers. The part bytes themselves
 * are written unchanged.
 */
final class CrLfMultipartSerializationWriter extends MultipartSerializationWriter
{
    public function writeStringValue(?string $key, ?string $value): void
    {
        if ($value === null) {
            return;
        }

        $stream = (new ReflectionProperty(MultipartSerializationWriter::class, 'writer'))->getValue($this);
        if (!$stream instanceof StreamInterface) {
            throw new RuntimeException('salable: multipart writer stream is missing');
        }
        if ($key !== null && $key !== '') {
            $stream->write($key . ': ');
        }
        $stream->write($value);
        $stream->write("\r\n");
    }
}
