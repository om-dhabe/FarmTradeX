<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Unit of Measurement (UOM) Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the standard units of measurement used throughout
    | the application for product inventory and trading operations.
    |
    */

    'weight' => [
        'Grams' => 'Grams',
        'Kg' => 'Kg',
        'Quintal' => 'Quintal',
        'Metric Ton' => 'Metric Ton',
    ],

    'volume' => [
        'Milliliter' => 'Milliliter',
        'Liter' => 'Liter',
        'Cubic Meter' => 'Cubic Meter',
    ],

    'count' => [
        'Units' => 'Units',
        'Pieces' => 'Pieces',
        'Dozen' => 'Dozen',
    ],

    'packaging' => [
        'Bags' => 'Bags',
        'Boxes' => 'Boxes',
        'Crates' => 'Crates',
        'Cartons' => 'Cartons',
        'Sacks' => 'Sacks',
        'Bales' => 'Bales',
    ],

    'length' => [
        'Meter' => 'Meter',
        'Feet' => 'Feet',
        'Inches' => 'Inches',
    ],

    'area' => [
        'Square Meter' => 'Square Meter',
        'Square Feet' => 'Square Feet',
        'Acre' => 'Acre',
        'Hectare' => 'Hectare',
    ],

    /*
    |--------------------------------------------------------------------------
    | All UOMs (Flat List)
    |--------------------------------------------------------------------------
    |
    | A flat array of all available UOMs for easy dropdown population.
    | This is ordered by most commonly used in agricultural trading.
    |
    */

    'all' => [
        // Weight
        'Grams',
        'Kgs',
        'Quintal',
        'Metric Ton',

        // Volume
        'Liter',
        'Milli Liter',
        'Cubic Meter',

        // Count
        'Unit',
        'Pieces',
        'Dozen',

        // Packaging
        'Bag',
        'Box',
        'Crate',
        'Booty',
        'Drum',
        'Bottle',
        'Sheet',
    ],

    /*
    |--------------------------------------------------------------------------
    | Conversion Factors
    |--------------------------------------------------------------------------
    |
    | Conversion factors to base units for calculations.
    | Base units: Kg for weight, Liter for volume, Units for count
    |
    */

    'conversions' => [
        // Weight conversions (to Kg)
        'Grams' => 0.001,
        'Kg' => 1,
        'Quintal' => 100,
        'Metric Ton' => 1000,

        // Volume conversions (to Liter)
        'Milliliter' => 0.001,
        'Liter' => 1,
        'Cubic Meter' => 1000,

        // Count (no conversion needed)
        'Units' => 1,
        'Pieces' => 1,
        'Dozen' => 12,
    ],

    /*
    |--------------------------------------------------------------------------
    | Display Abbreviations
    |--------------------------------------------------------------------------
    |
    | Short forms for display in compact views
    |
    */

    'abbreviations' => [
        'Grams' => 'g',
        'Kg' => 'kg',
        'Quintal' => 'Q',
        'Metric Ton' => 'MT',
        'Milliliter' => 'ml',
        'Liter' => 'L',
        'Cubic Meter' => 'm³',
        'Units' => 'U',
        'Pieces' => 'pcs',
        'Dozen' => 'dz',
        'Bags' => 'bags',
        'Boxes' => 'boxes',
        'Crates' => 'crates',
        'Cartons' => 'cartons',
        'Sacks' => 'sacks',
        'Bales' => 'bales',
        'Meter' => 'm',
        'Feet' => 'ft',
        'Square Meter' => 'sq.m',
        'Square Feet' => 'sq.ft',
        'Acre' => 'ac',
        'Hectare' => 'ha',
    ],
];
