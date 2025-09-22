<?php

namespace App\Mappers;

class OffPlanObjectMapper
{
    public static function map(array $data): array
    {
        $response = $data['data']['response'] ?? [];

        if (!is_array($response)) {
            return [];
        }

        $mapped = [];

        foreach ($response as $object) {

// var_dump(array_keys($object));



$milestones = [];

if (!empty($object['Layouts'])) {
    foreach ($object['Layouts'] as $layout) {
        if (!empty($layout['layoutPaymentPlan']) && is_array($layout['layoutPaymentPlan'])) {
            foreach ($layout['layoutPaymentPlan'] as $key => $value) {
                if (strpos($key, 'layoutPaymentMilestonesShort-') === 0 && is_array($value)) {
                    foreach ($value as $milestone) {
                        $milestones[] = [
                            'paymentPlanName' => $milestone['paymentPlanName'] ?? str_replace('layoutPaymentMilestonesShort-', '', $key),
                            'paymentMilestoneName' => $milestone['paymentMilestoneName'] ?? null,
                            'paymentMilestonePercentage' => $milestone['paymentMilestonePercentage'] ?? null,
                            'paymentMilestoneAmount' => $milestone['paymentMilestoneAmount'] ?? null,
                            'ModifiedDate' => $milestone['ModifiedDate'] ?? null,
                            'CreatedDate' => $milestone['CreatedDate'] ?? null,
                            '_id' => $milestone['_id'] ?? null,
                        ];
                    }
                }
            }
        }
    }
}


// echo "<pre>";
// print_r(array_keys($object));
// print_r($object['Layouts']);
// echo "</pre>";
// exit;




            $mapped[] = [
                'project_id'           => $object['project_id'] ?? null,
                'numeric_id'           => $object['numeric_id'] ?? null,
                'offplan_or_secondary' => $object['OffplanOrSecondary'] ?? null,
                'description'          => $object['Description'] ?? $object['description'] ?? '',
                'long_name'            => $object['LongName'] ?? null,
                'short_name'           => $object['ShortName'] ?? null,
                'modified_date'        => $object['ModifiedDate'] ?? null,
                'created_date'         => $object['CreatedDate'] ?? null,
                'images'               => $object['Images'] ?? [],
                'ceiling_height'       => $object['CeilingHeight'] ?? null,
                'layoutDeliveryDate' => $object['layoutDeliveryDate'] ?? $object['DeliveryDate'] ?? null,
                'LayoutPriceMin'       => $object['LayoutPriceMin'] ?? null,

                'floorplans' => array_map(function ($layout) {
                return [
                    'bedrooms'   => $layout['layoutBedRoomCount'] ?? null,
                    'total_area' => $layout['layoutAreaTotal'] ?? null,
                    'scheme'     => $layout['layoutScheme'] ?? [],
                    'unit'       => $layout['layoutUnitNumber'] ?? null,
                    'view'       => $layout['layoutView']['name'] ?? null,
                    'price'      => $layout['layoutPriceSelling'] ?? null,
                ];
            }, $object['Layouts'] ?? []),
                 'currency' => [
                   'currencySymbol' => $object['Currency']['currencySymbol'] ?? $object['Currency']['currencySymbol'] ?? null,
             ],

                'type' => [
                     'name' => $object['Type']['name'] ?? $object['Type']['name'] ?? null,
             ],

                'organization' => [
                    'organizationLogo' => $object['Organisation']['organizationLogo'] ?? null,
                    'organizationName' => $object['Organisation']['organizationName'] ?? null,
                    'organizationPhoneNumber' => $object['Organisation']['organizationPhoneNumber'] ?? $object['Organisation']['organizationPhoneNumber'] ?? null,
                    'organizationEmail' => $object['Organisation']['organizationEmail'] ?? $object['Organisation']['organizationEmail'] ?? null,
                ],

                'milestones' => $milestones,
            

                'location' => [
                'address' => $object['Location']['address'] ?? null,
                'country' => [
                    'name'                  => $object['Location']['country']['name'] ?? null,
                    'name_selected_language'=> $object['Location']['country']['name_selected_language'] ?? null,
                    'id'                    => $object['Location']['country']['id'] ?? null,
                ],
                'city' => [
                    'name'                  => $object['Location']['city']['name'] ?? null,
                    'name_selected_language'=> $object['Location']['city']['name_selected_language'] ?? null,
                    'id'                    => $object['Location']['city']['id'] ?? null,
                ],
                'district' => $object['Location']['district'] ?? null,
                'lat'      => $object['Location']['lat'] ?? null,
                'lng'      => $object['Location']['lng'] ?? null,
            ],
            ];
        }

        return $mapped;
    }

    /**
     * Map a single object response into the simplified shape.
     *
     * @param array $data
     * @return array
     */
    public static function mapSingle(array $data): array
    {
        // Detect object shape
        $object = $data['data']['response'][0] 
            ?? $data['response'][0] 
            ?? $data['data'] 
            ?? $data;

        if (!is_array($object) || empty($object)) {
            return [];
        }

        return [
            'project_id'           => $object['project_id'] ?? $object['ProjectId'] ?? null,
            'numeric_id'           => $object['numeric_id'] ?? $object['NumericId'] ?? null,
            'offplan_or_secondary' => $object['OffplanOrSecondary'] ?? $object['offplan_or_secondary'] ?? null,
            'description'          => $object['Description'] ?? $object['description'] ?? '',
            'long_name'            => $object['LongName'] ?? $object['long_name'] ?? '',
            'short_name'           => $object['ShortName'] ?? $object['short_name'] ?? '',
            'modified_date'        => $object['ModifiedDate'] ?? $object['modified_date'] ?? null,
            'created_date'         => $object['CreatedDate'] ?? $object['created_date'] ?? null,
            'images'               => $object['Images'] ?? $object['images'] ?? [],
            'ceiling_height'       => $object['CeilingHeight'] ?? $object['ceiling_height'] ?? null,
            'delivery_date'        => $object['DeliveryDate'] ?? $object['delivery_date'] ?? null,
            'type'                 => $object['Type']['name'] ?? $object['type'] ?? null,
            'location'             => $object['Location']['district'] ?? $object['location'] ?? null,
            'price'                => $object['LayoutPriceMin'] ?? $object['price'] ?? null,
            'developer'            => $object['Organisation']['organizationLogo'] ?? $object['developer'] ?? null,

            // Payment Plan
            'payment_plan' => array_map(function ($milestone) {
                return [
                    'name'       => strtolower($milestone['paymentMilestoneName'] ?? ''),
                    'percentage' => $milestone['paymentMilestonePercentage'] ?? null,
                ];
            }, 
            $object['paymentPlan']['layoutPaymentMilestonesShort-Payment Plan for Residents'] 
                ?? $object['paymentPlan']['layoutPaymentMilestonesShort-Payment Plan for International'] 
                ?? $object['paymentPlan']['layoutPaymentMilestonesShort-Main'] 
                ?? []),

            // Features
            'features' => array_map(function ($feature) {
                return [
                    'id'   => $feature['id'] ?? null,
                    'name' => $feature['name_selected_language'] ?? $feature['name'] ?? null,
                ];
            }, $object['Features'] ?? []),

            // Files / Brochures
            'folder' => array_map(function ($file) {
                return [
                    'id'            => $file['_id'] ?? null,
                    'file_url'      => $file['fileFile'] ?? null,
                    'file_name'     => $file['fileName'] ?? null,
                    'custom_name'   => $file['fileCustomName'] ?? null,
                    'status'        => $file['fileStatus'] ?? null,
                    'size'          => $file['fileSize'] ?? null,
                    'created_date'  => $file['CreatedDate'] ?? null,
                    'modified_date' => $file['ModifiedDate'] ?? null,
                ];
            }, $object['Folder'] ?? []),

            // ✅ Floorplans (loop all layouts)
            'floorplans' => array_map(function ($layout) {
                return [
                    'bedrooms'   => $layout['layoutBedRoomCount'] ?? null,
                    'total_area' => $layout['layoutAreaTotal'] ?? null,
                    'scheme'     => $layout['layoutScheme'] ?? [],
                    'unit'       => $layout['layoutUnitNumber'] ?? null,
                    'view'       => $layout['layoutView']['name'] ?? null,
                    'price'      => $layout['layoutPriceSelling'] ?? null,
                ];
            }, $object['Layouts'] ?? []),
        ];
    }
}