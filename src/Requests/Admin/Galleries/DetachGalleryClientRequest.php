<?php

declare(strict_types=1);

namespace FiftySq\Sdk\Requests\Admin\Galleries;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Remove a client's access to a gallery.
 */
class DetachGalleryClientRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $galleryUid,
        private readonly string $clientUid,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/admin/galleries/'.$this->galleryUid.'/clients/'.$this->clientUid;
    }
}
