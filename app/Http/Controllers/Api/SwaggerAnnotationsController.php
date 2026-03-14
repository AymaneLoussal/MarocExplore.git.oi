<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *   title="MarocExplore API",
 *   description="Morocco Travel REST API",
 *   version="1.0.0",
 *   @OA\Contact(
 *     email="api@maroc-explore.com"
 *   )
 * )
 * @OA\Server(
 *   url="http://localhost:8000",
 *   description="Local development"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth", 
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */

/**
 * @OA\Schema(
 *   schema="User",
 *   type="object",
 *   title="User",
 *   description="User model",
 *   @OA\Property(property="id", type="integer"),
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="email", type="string")
 * )
 */

/**
 * @OA\Schema(
 *   schema="Itinerary",
 *   type="object",
 *   title="Itinerary",
 *   description="Travel Itinerary",
 *   @OA\Property(property="id", type="integer"),
 *   @OA\Property(property="title", type="string"),
 *   @OA\Property(property="category", type="string"),
 *   @OA\Property(property="duration", type="integer"),
 *   @OA\Property(property="image", type="string", nullable=true),
 *   @OA\Property(property="user", ref="#/components/schemas/User")
 * )
 */

/**
 * @OA\Schema(
 *   schema="Destination",
 *   type="object", 
 *   title="Destination",
 *   description="Trip destination",
 *   @OA\Property(property="id", type="integer"),
 *   @OA\Property(property="name", type="string"),
 *   @OA\Property(property="lodging", type="string"),
 *   @OA\Property(property="places_to_visit", type="string"),
 *   @OA\Property(property="activities", type="string"),
 *   @OA\Property(property="foods_to_try", type="string")
 * )
 */

/**
 * @OA\Schema(
 *   schema="ErrorResponse",
 *   type="object",
 *   title="Error Response",
 *   @OA\Property(property="success", type="boolean", example=false),
 *   @OA\Property(property="message", type="string")
 * )
 */

/**
 * Minimal PathItem to ensure swagger-php finds at least one path during scan.
 *
 * @OA\PathItem(
 *     path="/api/health",
 *     @OA\Get(
 *         summary="Health check",
 *         @OA\Response(response=200, description="OK")
 *     )
 * )
 */

class SwaggerAnnotationsController extends Controller
{
    /**
     * Display the Swagger UI documentation
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MarocExplore API - Swagger UI</title>
    <link rel="stylesheet" type="text/css" href="/vendor/swagger-api/swagger-ui/swagger-ui.css" >
    <link rel="icon" type="image/png" href="/vendor/swagger-api/swagger-ui/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="/vendor/swagger-api/swagger-ui/favicon-16x16.png" sizes="16x16" />
    <style>
      html {
        box-sizing: border-box;
        overflow: -moz-scrollbars-vertical;
        overflow-y: scroll;
      }
      *,
      *:before,
      *:after {
        box-sizing: inherit;
      }
      body {
        margin: 0;
        background: #fafafa;
      }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>
    <script src="/vendor/swagger-api/swagger-ui/swagger-ui-bundle.js"></script>
    <script src="/vendor/swagger-api/swagger-ui/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            // Build Swagger UI
            const ui = SwaggerUIBundle({
                url: "/api/documentation/api.json",
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "BaseLayout"
            })
            window.ui = ui
        }
    </script>
</body>
</html>
HTML;
        return response($html)->header('Content-Type', 'text/html');
    }

    /**
     * OAuth2 callback handler
     *
     * @return \Illuminate\Http\Response
     */
    public function oauth2Callback()
    {
        $html = <<<'HTML'
        <!DOCTYPE html>
        <html>
        <head>
            <title>Swagger UI: OAuth2 Redirect</title>
        </head>
        <body onload="run()">
            <script>
                'use strict';
                function run () {
                    var oauth2 = window.opener.swaggerUIRedirectOauth2;
                    var sentState = oauth2.state;
                    var redirectUrl = window.location.href;
                    var issuedState = getQueryStringParam(redirectUrl, 'state');
                    if (sentState !== issuedState) {
                        window.close();
                        return;
                    }
                    oauth2.auth.code = getQueryStringParam(redirectUrl, 'code');
                    oauth2.auth.state = issuedState;
                    for (var key in oauth2.state) {
                        if (oauth2.state.hasOwnProperty(key)) {
                            oauth2.auth[key] = oauth2.state[key];
                        }
                    }
                    window.setTimeout(function() {
                        window.close();
                    }, 1000);
                }

                function getQueryStringParam(url, param) {
                    const urlObj = new URL(url);
                    return urlObj.searchParams.get(param);
                }
            </script>
        </body>
        </html>
        HTML;
        return response($html)->header('Content-Type', 'text/html');
    }
}
