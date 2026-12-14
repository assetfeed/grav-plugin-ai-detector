<?php

namespace Grav\Plugin\AiDetector;

use Grav\Plugin\Api\Controllers\AbstractApiController;
use Grav\Plugin\Api\Exceptions\ApiException;
use Grav\Plugin\Api\Exceptions\NotFoundException;
use Grav\Plugin\Api\Exceptions\ValidationException;
use Grav\Plugin\Api\Response\ApiResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/** The check for Admin2. Loaded only when the API plugin fires onApiRegisterRoutes. */
final class AiDetectorApiController extends AbstractApiController
{
    /** POST /ai-detector/check {"route": "/blog/post"}: sends the saved Markdown of that page to the detector. */
    public function check(ServerRequestInterface $request): ResponseInterface
    {
        $this->requirePermission($request, 'api.pages.write');

        $route = $this->getRequestBody($request)['route'] ?? null;

        if (!is_string($route) || $route === '') {
            throw new ValidationException('Send the page route as "route".');
        }

        $page = $this->resolvePageByRoute($route) ?? throw new NotFoundException('Page not found.');
        $this->authorizePageAction($request, $page, 'update', 'api.pages.write');

        [$status, $body] = AiDetectorClient::fromGrav($this->grav)->check((string) $page->rawMarkdown());

        if ($status !== 200) {
            throw new ApiException($status, 'AI detector', $body['error']['message'] ?? 'Could not reach the AI detector.');
        }

        return ApiResponse::create($body['data']);
    }
}
