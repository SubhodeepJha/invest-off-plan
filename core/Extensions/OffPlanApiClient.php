<?php
 
namespace App\Extensions;
 
class PropertyFinderApiClient
{
    protected static $base_url = 'https://atlas.propertyfinder.com/v1/';

    protected static function getApiKey()
    {
        return get_option('propertyfinder_api_key');
    }

    protected static function getApiSecret()
    {
        return get_option('propertyfinder_api_secret');
    }

    /**
     * 🔑 Get JWT Token from PropertyFinder
     */
    protected static function getToken()
    {
        $cache_key = 'propertyfinder_jwt_token';
        $token = get_transient($cache_key);

        if ($token !== false) {
            return $token; // reuse cached token
        }

        $response = wp_remote_post(self::$base_url . 'auth/token', [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'body' => wp_json_encode([
                'api_key'    => self::getApiKey(),
                'api_secret' => self::getApiSecret(),
            ]),
            'timeout' => 10,
        ]);

        if (is_wp_error($response)) {
            return null;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        $token = $body['access_token'] ?? null;

        if ($token) {
            set_transient($cache_key, $token, 55 * MINUTE_IN_SECONDS);
        }

        return $token;
    }

    public static function request($endpoint, $params = [], $cache_ttl = 600)
    {
        $token = self::getToken();
        if (!$token) {
            return ['success' => false, 'error' => 'No valid API token'];
        }

        $url = rtrim(self::$base_url, '/') . '/' . ltrim($endpoint, '/');
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $response = wp_remote_get($url, [
            'timeout' => 10,
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
            ],
        ]);

        return self::formatResponse($response);
    }

    public static function requestPost($endpoint, $body = [])
    {
        $token = self::getToken();
        if (!$token) {
            return ['success' => false, 'error' => 'No valid API token'];
        }

        $url = rtrim(self::$base_url, '/') . '/' . ltrim($endpoint, '/');

        $response = wp_remote_post($url, [
            'timeout' => 10,
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ],
            'body' => !empty($body) ? wp_json_encode($body) : null,
        ]);

        return self::formatResponse($response);
    }

    protected static function formatResponse($response)
    {
        if (is_wp_error($response)) {
            return [
                'success' => false,
                'error'   => $response->get_error_message(),
            ];
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        return [
            'success' => ($code >= 200 && $code < 300),
            'status'  => $code,
            'data'    => $data,
        ];
    }

    /* -----------------------------
       Auth
    ------------------------------*/
    public static function issueToken()
    {
        return self::requestPost('auth/token', [
            'api_key'    => self::getApiKey(),
            'api_secret' => self::getApiSecret(),
        ]);
    }






    /* -----------------------------
       Users
    ------------------------------*/
    public static function createUser($body = [])
    {
        return self::requestPost('users', $body);
    }

    public static function getUsers($params = [])
    {
        return self::request('users', $params);
    }

    public static function updateUser($id, $body = [])
    {
        return self::requestPost("users/$id", $body);
    }

    public static function updatePublicProfile($id, $body = [])
    {
        return self::requestPost("public-profiles/$id", $body);
    }

    public static function submitProfileVerification($id)
    {
        return self::requestPost("public-profiles/$id/submit-verification");
    }

    /* -----------------------------
       Roles
    ------------------------------*/
    public static function getRoles()
    {
        return self::request('roles');
    }

    /* -----------------------------
       Listings
    ------------------------------*/
    public static function getListings($args = [])
    {
        return self::request('listings', $args);
    }

    public static function getListingById($id)
    {
        return self::request("listings/$id");
    }

    public static function createListing($body = [])
    {
        return self::requestPost('listings', $body);
    }

    public static function updateListing($id, $body = [])
    {
        return self::requestPost("listings/$id", $body);
    }

    public static function deleteListing($id)
    {
        return self::requestPost("listings/$id/delete");
    }

    public static function getListingPrices($id)
    {
        return self::request("listings/$id/publish/prices");
    }

    public static function publishListing($id)
    {
        return self::requestPost("listings/$id/publish");
    }

    public static function unpublishListing($id)
    {
        return self::requestPost("listings/$id/unpublish");
    }

    public static function upgradeListing($id, $body = [])
    {
        return self::requestPost("listings/$id/upgrades", $body);
    }

    public static function getListingUpgrades($id)
    {
        return self::request("listings/$id/upgrades");
    }

    /* -----------------------------
       Compliances
    ------------------------------*/
    public static function getCompliance($permitNumber, $licenseNumber)
    {
        return self::request("compliances/$permitNumber/$licenseNumber");
    }

    /* -----------------------------
       Listing Verifications
    ------------------------------*/
    public static function getListingVerifications($params = [])
    {
        return self::request('listing-verifications', $params);
    }

    public static function createListingVerification($body = [])
    {
        return self::requestPost('listing-verifications', $body);
    }

    public static function checkListingVerificationEligibility($body = [])
    {
        return self::requestPost('listing-verifications/eligibility-check', $body);
    }

    /* -----------------------------
       Locations
    ------------------------------*/
    public static function getLocations($params = [])
    {
        return self::request('locations', $params);
    }

    /* -----------------------------
       Leads
    ------------------------------*/
    public static function getLeads($params = [])
    {
        return self::request('leads', $params);
    }

    /* -----------------------------
       Projects
    ------------------------------*/
    public static function getProjectById($id)
    {
        return self::request("projects/$id");
    }

    /* -----------------------------
       Statistics
    ------------------------------*/
    public static function getPublicProfileStats($params = [])
    {
        return self::request('stats/public-profiles', $params);
    }

    /* -----------------------------
       Credits
    ------------------------------*/
    public static function getCreditsBalance()
    {
        return self::request('credits/balance');
    }

    /* -----------------------------
       Webhooks
    ------------------------------*/
    public static function getWebhooks()
    {
        return self::request('webhooks');
    }

    public static function createWebhook($body = [])
    {
        return self::requestPost('webhooks', $body);
    }

    public static function deleteWebhook($eventId)
    {
        return self::requestPost("webhooks/$eventId/delete");
    }
}
