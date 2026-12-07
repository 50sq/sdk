<?php

declare(strict_types=1);

namespace FiftySq\Sdk\Requests\Admin\Galleries;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Give a client access to a gallery. Repeating it keeps a single link.
 */
class AttachGalleryClientRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $galleryUid,
        private readonly string $clientUid,
        private readonly ?string $expiresAt = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/admin/galleries/'.$this->galleryUid.'/clients/'.$this->clientUid;
    }

    protected function defaultBody(): array
    {
        return array_filter(['expires_at' => $this->expiresAt]);
    }
}
