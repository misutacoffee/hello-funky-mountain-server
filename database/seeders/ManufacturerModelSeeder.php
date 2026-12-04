<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ManufacturerModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manufacturers = [
            'Blackmagic Design' => [
                'URSA Cine',
                'URSA Cine Immersive', 
                'PYXIS 6K', 
                'PYXIS 12K', 
                'URSA Mino Pro 4.6K G2', 
                'Camera Fiber Converter', 
                'DaVinci Resolve Speed Editor', 
                'DaVinci Resolve Editor Keyboard', 
                'Fairlight Live', 
                'Fairlight Live Audio Panel 10', 
                'Fusion Studio', 
                'ATEM Mino Pro', 
                'ATEM Mini Pro ISO', 
                'ATEM SDI', 
                'ATEM 4 M/E Constellation IP', 
                'ATEM Micro Camera Panel', 
                'HyperDeck Extreme 4k HDR', 
                'HyperDeck Shuttle 4K Pro', 
                'ATEM Streaming Bridge', 
                'UltraStudio Express Recorder 3G', 
                'Intensity Pro 4K', 
                'Micro Converter HDMI to SDI 3G', 
                'SmartView', 
            ], 
            'Canon' => [
                'EOS R100',
                'EOS R50 V', 
                'PowerShot V10', 
                'EOS R6 Mark III', 
                'EOS R8 Mark II', 
                'EOS R3', 
                'RF20-50mm F4 L IS USM PZ', 
                'RF14mm F1.4 L VCM', 
                'RF7-14mm F2.8-3.5 L Fisheye STM', 
                'RF24mm F1.4 L VCM', 
                'RF28-70mm F2.8 IS STM', 
                'RF70-200mm F2.8 L IS USM', 
                'RF85mm F1.2 L USM', 
            ], 
            'Pioneer' => [
                'DDJ-FLX2',
                'DDJ-FLX10', 
                'XDJ-AZ', 
                'OMNIS-DUO', 
                'OPUS-QUAD', 
                'XDJ-RX3', 
                'CDJ-3000X', 
                'CDJ-3000', 
                'PLX-CRSS12', 
                'PLX-1000', 
                'DJM-A7', 
                'DJM-V5', 
                'DJM-A9', 
                'DJM-V10', 
            ], 
            'Sony' => [
                'FE 8-14mm F3.5 Fisheye G',
                'FE 50-150mm F2 GM', 
                'FE 16mm f/1.8 G', 
                'FE 28-70mm F2 GM', 
                'FE 85mm F1.4 GM II', 
                'FE 16-35mm F2.8 GM II', 
                'FE 50mm F1.4 GM', 
                'FE 20-70mm F4 G', 
                'FE 16-35mm F2.8 GM', 
                'FE 70-200mm F2.8 GM OSS', 
                'FE 100-400mm F4.5-5.6 GM OSS', 
                'FE 35mm F1.4 GM', 
                'FE 50mm F1.2 GM', 
                'FE 14mm F1.8 GM', 
                'FE 12-24mm F2.8 GM', 
                'Alpha 7R VI', 
                'Alpha 7 V', 
                'Alpha 9 III', 
                'Alpha 1 II', 
                'Alpha 7 III', 
            ], 
            'Yamaha' => [
                '', 
            ], 
            'Samsung' => [
                '', 
            ], 
            'Epson' => [
                '', 
            ], 
            'DJI' => [
                '', 
            ], 
            'JBL' => [
                '', 
            ]
        ];
    }
}
