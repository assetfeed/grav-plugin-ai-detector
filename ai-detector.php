<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use Grav\Common\Utils;
use Grav\Plugin\Api\Controllers\AbstractApiController;
use Grav\Framework\Psr7\Response;
use Grav\Plugin\AiDetector\AiDetectorApiController;
use Grav\Plugin\AiDetector\AiDetectorClient;
use Grav\Plugin\AiDetector\Gate;
use RocketTheme\Toolbox\Event\Event;

/**
 * AI detector for Grav Admin: a "Check for AI" button under the Markdown editor of a page. The browser posts the text to the
 * admin's own task; this plugin forwards it to AssetFeed with the key from the plugin settings. Nothing is stored.
 * On Grav 2 with Admin2 the same check runs from an API route and a panel in the page editor.
 */
class AiDetectorPlugin extends Plugin
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
            // Fired by the API plugin that Admin2 runs on (Grav 2); never fired with classic Admin.
            'onApiRegisterRoutes' => ['onApiRegisterRoutes', 0],
            'onApiContextPanels' => ['onApiContextPanels', 0],
        ];
    }

    public function onPluginsInitialized(): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        require_once __DIR__ . '/classes/AiDetectorClient.php';
        require_once __DIR__ . '/classes/Gate.php';

        $this->enable([
            'onAdminTaskExecute' => ['onAdminTaskExecute', 0],
            'onTwigSiteVariables' => ['onTwigSiteVariables', 0],
        ]);
    }

    public function onApiRegisterRoutes(Event $event): void
    {
        // Grav 1.7 has no API plugin; this guard keeps the controller file from being loaded there.
        if (!class_exists(AbstractApiController::class)) {
            return;
        }

        require_once __DIR__ . '/classes/AiDetectorClient.php';
        require_once __DIR__ . '/classes/Gate.php';
        require_once __DIR__ . '/classes/AiDetectorApiController.php';

        $event['routes']->post('/ai-detector/check', [AiDetectorApiController::class, 'check']);
    }

    /** A button in the page editor of Admin2; the panel is admin-next/panels/ai-detector.js. */
    public function onApiContextPanels(Event $event): void
    {
        $panels = $event['panels'];
        $panels[] = [
            'id' => 'ai-detector',
            'plugin' => 'ai-detector',
            'label' => 'Check for AI writing',
            'icon' => 'scan-search',
            'contexts' => ['pages'],
            'priority' => 0,
            'width' => 420,
            'authorize' => 'api.pages.write',
        ];
        $event['panels'] = $panels;
    }

    /** The script goes on the page editor only; it does nothing when the page has no Markdown content field. */
    public function onTwigSiteVariables(): void
    {
        if ($this->grav['admin']->location === 'pages') {
            $this->grav['assets']->addJs('plugin://ai-detector/js/aidetector.js', ['group' => 'bottom']);
        }
    }

    /**
     * Task "aidetector". Admin has already required a signed-in admin user and checked the admin nonce of the POST before it
     * fires this event; the gate checks both again, so the route stays closed if that ever changes.
     */
    public function onAdminTaskExecute(Event $event): void
    {
        if ($event['method'] !== 'task' . ucfirst(Gate::TASK)) {
            return;
        }

        $nonce = $_POST['admin-nonce'] ?? null;
        $client = AiDetectorClient::fromGrav($this->grav);

        [$status, $body] = Gate::handle(
            $_SERVER['REQUEST_METHOD'] ?? '',
            $this->grav['admin']->authorize(['admin.pages', 'admin.pages.update', 'admin.super']),
            is_string($nonce) && Utils::verifyNonce($nonce, 'admin-form'),
            $_POST['text'] ?? null,
            $client,
        );

        $this->grav->close(new Response($status, ['Content-Type' => 'application/json', 'Cache-Control' => 'no-store'], json_encode($body)));
    }
}
