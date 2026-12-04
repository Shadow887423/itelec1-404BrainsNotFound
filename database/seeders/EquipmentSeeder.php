<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Seed 12 realistic CCS laboratory equipment records across categories.
     */
    public function run(): void
    {
        $items = [
            [
                'category' => 'Projectors',
                'name' => 'Epson EB-E01 XGA Projector',
                'description' => '3,300-lumen 3LCD classroom and laboratory projector with HDMI and VGA inputs.',
                'quantity_on_hand' => 6,
            ],
            [
                'category' => 'Projectors',
                'name' => 'BenQ MS560 SVGA DLP Projector',
                'description' => '4,000-lumen DLP projector for CCS lecture rooms and capstone presentations.',
                'quantity_on_hand' => 4,
            ],
            [
                'category' => 'Projectors',
                'name' => 'Portable Tripod Projection Screen (70-inch)',
                'description' => 'Foldable matte-white tripod projection screen for temporary lab setups.',
                'quantity_on_hand' => 3,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'HDMI Cable (3m, High-Speed)',
                'description' => '3-meter shielded HDMI 2.0 cable for laptop-to-projector and monitor connections.',
                'quantity_on_hand' => 15,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'HDMI Cable (5m, Long-Run)',
                'description' => '5-meter heavy-duty HDMI cable for podium-to-ceiling projector runs.',
                'quantity_on_hand' => 8,
            ],
            [
                'category' => 'HDMI & VGA Cables',
                'name' => 'VGA Cable with Audio Line (3m)',
                'description' => 'Standard 15-pin D-Sub VGA cable for legacy lab monitors and projectors.',
                'quantity_on_hand' => 10,
            ],
            [
                'category' => 'Extension Cords',
                'name' => 'Heavy-Duty 6-Gang Surge Protector Strip (5m)',
                'description' => '6-outlet surge-protected extension cord with individual switches for lab benches.',
                'quantity_on_hand' => 12,
            ],
            [
                'category' => 'Extension Cords',
                'name' => '4-Outlet Power Extension Cord (3m)',
                'description' => 'Compact 4-gang universal extension cord for laptop charging and projector setups.',
                'quantity_on_hand' => 14,
            ],
            [
                'category' => 'Extension Cords',
                'name' => '10-Meter Heavy-Duty Extension Reel',
                'description' => '10-meter retractable power cord reel for auditorium and corridor events.',
                'quantity_on_hand' => 5,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Arduino Uno R3 Starter Kit',
                'description' => 'Microcontroller kit with Arduino Uno R3, breadboard, jumper wires, LEDs, and sensors.',
                'quantity_on_hand' => 20,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Cisco Networking Lab Patch Kit',
                'description' => 'Bundle containing Cat6 patch cords, RJ45 crimper, cable tester, and console cable.',
                'quantity_on_hand' => 10,
            ],
            [
                'category' => 'Activity Kits',
                'name' => 'Raspberry Pi 4 Model B Lab Kit',
                'description' => 'Single-board computer kit with 4GB Raspberry Pi 4, microSD card, case, and power adapter.',
                'quantity_on_hand' => 8,
            ],
        ];

        $categories = EquipmentCategory::all()->keyBy('name');

        foreach ($items as $item) {
            $category = $categories->get($item['category'])
                ?? EquipmentCategory::firstOrCreate(['name' => $item['category']]);

            Equipment::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                ],
                [
                    'description' => $item['description'],
                    'quantity_on_hand' => $item['quantity_on_hand'],
                ]
            );
        }
    }
}
