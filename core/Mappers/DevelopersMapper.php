<?php

namespace App\Mappers;

/**
 * DevelopersMapper
 *
 * Normalize developer API responses into a simple array shape.
 */
class DevelopersMapper
{
    /**
     * Map a developers list response into simplified arrays.
     * Accepts shapes like ['response' => [...]] or a raw list.
     *
     * @param array $data
     * @return array
     */
    public static function map(array $data): array
    {
        if (isset($data['response']) && is_array($data['response'])) {
            $response = $data['response'];
        } elseif (isset($data['data']) && isset($data['data']['response']) && is_array($data['data']['response'])) {
            $response = $data['data']['response'];
        } elseif (self::looksLikeList($data)) {
            $response = $data;
        } else {
            $response = [];
        }

        $mapped = [];
        foreach ($response as $dev) {
            if (!is_array($dev)) continue;

            // var_dump($dev);
            $mapped[] = [
                'project_id'           => $dev['project_id'] ?? null,
                'numeric_id'           => $dev['numeric_id'] ?? null,
                'offplan_or_secondary' => $dev['OffplanOrSecondary'] ?? null,
                'description'          => $dev['Description'] ?? $dev['description'] ?? '',
                'long_name'            => $dev['LongName'] ?? null,
                'short_name'           => $dev['ShortName'] ?? null,
                'modified_date'        => $dev['ModifiedDate'] ?? null,
                'created_date'         => $dev['CreatedDate'] ?? null,
                'images'               => $dev['Images'] ?? [],
                'ceiling_height'       => $dev['CeilingHeight'] ?? null,
                'layoutDeliveryDate' => $dev['layoutDeliveryDate'] ?? $dev['DeliveryDate'] ?? null,
                'LayoutPriceMin'       => $dev['LayoutPriceMin'] ?? null,
                 'currency' => [
                   'currencySymbol' => $dev['Currency']['currencySymbol'] ?? $dev['Currency']['currencySymbol'] ?? null,
             ],

                'type' => [
                     'name' => $dev['Type']['name'] ?? $dev['Type']['name'] ?? null,
             ],

                'organization' => [
                    'organizationName'        => $dev['organizationName'] ?? null,
                    'organizationDescription' => $dev['organizationDescription'] ?? null,
                    'organizationLogo'        => $dev['organizationLogoHorizontal'] ?? null,
                    'organizationCountry'     => $dev['organizationCountry'] ?? null,
                    'organizationCity'        => $dev['organizationCity'] ?? null,
                ],
         

                'location' => [
                'address' => $dev['Location']['address'] ?? null,
                'country' => [
                    'name'                  => $dev['Location']['country']['name'] ?? null,
                    'name_selected_language'=> $dev['Location']['country']['name_selected_language'] ?? null,
                    'id'                    => $dev['Location']['country']['id'] ?? null,
                ],
                'city' => [
                    'name'                  => $dev['Location']['city']['name'] ?? null,
                    'name_selected_language'=> $dev['Location']['city']['name_selected_language'] ?? null,
                    'id'                    => $dev['Location']['city']['id'] ?? null,
                ],
                'district' => $dev['Location']['district'] ?? null,
                'lat'      => $dev['Location']['lat'] ?? null,
                'lng'      => $dev['Location']['lng'] ?? null,
            ],
            ];
        }

        return $mapped;
    }

    /**
     * Map a single developer dev (from wrapper or raw) to simplified shape.
     *
     * @param array $data
     * @return array
     */
   public static function mapSingle(array $data, $id = null): array
{
    $list = [];

    if (isset($data['response']) && is_array($data['response'])) {
        $list = $data['response'];
    } elseif (isset($data['data']['response']) && is_array($data['data']['response'])) {
        $list = $data['data']['response'];
    } elseif (self::looksLikeList($data)) {
        $list = $data;
    }

    // If ID is provided, find that specific developer
    if ($id) {
        foreach ($list as $dev) {
            if (($dev['numeric_id'] ?? $dev['project_id'] ?? null) == $id) {
                $target = $dev;
                break;
            }
        }
    }

    // fallback to first item if ID not provided or not found
    $target = $target ?? reset($list) ?: [];

    if (!is_array($target) || empty($target)) return [];

    return [
        'id'         => $target['_id'] ?? null,
        'numeric_id' => $target['numeric_id'] ?? null,
        'modified'   => $target['ModifiedDate'] ?? null,
        'created'    => $target['CreatedDate'] ?? null,
        'organization' => [
            'name'        => $target['organizationName'] ?? null,
            'description' => $target['organizationDescription'] ?? null,
            'logo'        => $target['organizationLogoHorizontal'] ?? null,
            'country'     => $target['organizationCountry'] ?? null,
            'city'        => $target['organizationCity'] ?? null,
        ],
    ];
}

}
