<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use App\Models\DeviceSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackActivityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Update device session activity
        if (auth()->check()) {
            DeviceSession::registerOrUpdateDevice();
        }
        
        $response = $next($request);
        
        // Track specific admin activities after response
        if (auth()->check() && $request->is('admin/*') && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $this->trackActivity($request, $response);
        }
        
        return $response;
    }
    
    private function trackActivity(Request $request, Response $response)
    {
        // Only track successful responses
        if ($response->getStatusCode() >= 400) {
            return;
        }
        
        $routeName = $request->route()?->getName();
        $method = $request->method();
        $uri = $request->path();
        
        $action = $this->determineAction($routeName, $method, $uri);
        
        if ($action) {
            ActivityLog::logActivity(
                $action,
                null,
                null,
                null,
                $this->generateDescription($action, $routeName, $request)
            );
        }
    }
    
    private function determineAction(?string $routeName, string $method, string $uri): ?string
    {
        // Map route patterns to actions
        $patterns = [
'admin.products.store' => 'product_created',
            'admin.products.update' => 'product_updated',
            'admin.products.destroy' => 'product_deleted',
            'admin.pages.home.update' => 'home_page_updated',
            'admin.pages.about.update' => 'about_page_updated',
            'admin.pages.contact.update' => 'contact_page_updated',
            'admin.settings.logo' => 'logo_updated',
            'admin.settings.careers.update' => 'careers_settings_updated',
            'admin.settings.footer' => 'footer_updated',
            'admin.careers.store' => 'job_created',
            'admin.careers.update' => 'job_updated',
            'admin.careers.destroy' => 'job_deleted',
            'admin.contacts.destroy' => 'contact_deleted',
            'admin.contacts.status' => 'contact_status_updated',
            'admin.seo.update' => 'seo_updated',
            'admin.seo.reset' => 'seo_reset',
        ];
        
        if ($routeName && isset($patterns[$routeName])) {
            return $patterns[$routeName];
        }
        
        // Fallback to generic patterns
        if (str_contains($uri, 'products') && $method === 'POST') return 'product_created';
        if (str_contains($uri, 'products') && in_array($method, ['PUT', 'PATCH'])) return 'product_updated';
        if (str_contains($uri, 'products') && $method === 'DELETE') return 'product_deleted';
        
        return null;
    }
    
    private function generateDescription(string $action, ?string $routeName, Request $request): string
    {
        $descriptions = [
            'project_created' => 'Created a new project',
            'project_updated' => 'Updated project information',
            'project_deleted' => 'Deleted a project',
            'home_page_updated' => 'Updated home page content',
            'about_page_updated' => 'Updated about page content',
            'contact_page_updated' => 'Updated contact page content',
            'logo_updated' => 'Updated website logo',
            'careers_settings_updated' => 'Updated careers page settings',
            'footer_updated' => 'Updated website footer',
            'job_created' => 'Created a new job posting',
            'job_updated' => 'Updated job posting',
            'job_deleted' => 'Deleted job posting',
            'contact_deleted' => 'Deleted contact message',
            'contact_status_updated' => 'Updated contact message status',
            'seo_updated' => 'Updated SEO settings and regenerated sitemap',
            'seo_reset' => 'Reset all SEO settings to defaults',
        ];
        
        return $descriptions[$action] ?? 'Performed admin action: ' . $action;
    }
}
