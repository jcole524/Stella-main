<?php

namespace App\Support;

/**
 * Temporary sample data for future Stella's Cuisine screens.
 * The existing application dashboard and operational modules use database data.
 */
class SampleData
{
    public static function branches(): array
    {
        return ['Main Branch', 'Branch 2', 'Branch 3'];
    }

    public static function dashboard(): array
    {
        return [
            'kpis' => [
                ['label' => 'Gross sales today', 'value' => '₱48,250', 'note' => '▲ 12% vs last Monday', 'tone' => 'success'],
                ['label' => 'Transactions', 'value' => '312', 'note' => '▲ 5%', 'tone' => 'success'],
                ['label' => 'Pending pre-orders', 'value' => '14', 'note' => '6 due tomorrow', 'tone' => 'warning'],
                ['label' => 'Low-stock items', 'value' => '7', 'note' => '2 critical', 'tone' => 'danger'],
            ],
            'branchSales' => [
                ['name' => 'Main Branch', 'sales' => '₱21,400', 'pct' => 100, 'color' => 'var(--green-500)', 'meta' => '138 transactions · 4 staff on shift'],
                ['name' => 'Branch 2', 'sales' => '₱15,100', 'pct' => 71, 'color' => 'var(--green-400)', 'meta' => '101 transactions · 3 staff on shift'],
                ['name' => 'Branch 3', 'sales' => '₱11,750', 'pct' => 55, 'color' => 'var(--yellow-500)', 'meta' => '73 transactions · 3 staff on shift'],
            ],
            'bestSellers' => [
                ['name' => 'Pancit Malabon (bilao, large)', 'qty' => 42],
                ['name' => 'Sapin-sapin (tray)', 'qty' => 38],
                ['name' => 'Bibingka', 'qty' => 96],
                ['name' => 'Kutsinta (dozen)', 'qty' => 55],
                ['name' => 'Biko (llanera)', 'qty' => 31],
            ],
            'lowStock' => [
                ['item' => 'Glutinous rice flour', 'branch' => 'Branch 3', 'left' => '2 kg left', 'tone' => 'danger'],
                ['item' => 'Shrimp (pancit topping)', 'branch' => 'Main Branch', 'left' => '1.5 kg left', 'tone' => 'danger'],
                ['item' => 'Coconut milk', 'branch' => 'Branch 2', 'left' => '6 L left', 'tone' => 'warning'],
                ['item' => 'Banana leaves', 'branch' => 'Branch 3', 'left' => '20 pcs left', 'tone' => 'warning'],
            ],
            'preOrders' => [
                ['id' => 'PO-1041', 'customer' => 'Dela Cruz family', 'items' => '2× Pancit Malabon bilao (L), 1× Sapin-sapin', 'branch' => 'Main Branch', 'pickup' => 'Dec 1, 10:00 AM', 'status' => 'Preparing', 'tone' => 'warning'],
                ['id' => 'PO-1042', 'customer' => 'St. Joseph Parish', 'items' => '5× Kakanin party tray', 'branch' => 'Branch 2', 'pickup' => 'Dec 1, 2:00 PM', 'status' => 'Confirmed', 'tone' => 'info'],
                ['id' => 'PO-1043', 'customer' => 'R. Santos', 'items' => '1× Pancit Malabon bilao (M)', 'branch' => 'Branch 3', 'pickup' => 'Dec 1, 4:30 PM', 'status' => 'Unpaid', 'tone' => 'danger'],
                ['id' => 'PO-1039', 'customer' => 'Office order – 20 pax', 'items' => 'Pancit + kakanin combo', 'branch' => 'Main Branch', 'pickup' => 'Today, 6:00 PM', 'status' => 'Ready', 'tone' => 'success'],
            ],
        ];
    }

    public static function menu(): array
    {
        return [
            ['id' => 'pm-s', 'name' => 'Pancit Malabon (bilao, S)', 'category' => 'pancit', 'price' => 450, 'stock' => 12],
            ['id' => 'pm-m', 'name' => 'Pancit Malabon (bilao, M)', 'category' => 'pancit', 'price' => 750, 'stock' => 8],
            ['id' => 'pm-l', 'name' => 'Pancit Malabon (bilao, L)', 'category' => 'pancit', 'price' => 1100, 'stock' => 5],
            ['id' => 'pm-solo', 'name' => 'Pancit Malabon (solo)', 'category' => 'pancit', 'price' => 120, 'stock' => 30],
            ['id' => 'bibingka', 'name' => 'Bibingka', 'category' => 'kakanin', 'price' => 60, 'stock' => 40],
            ['id' => 'puto', 'name' => 'Puto (dozen)', 'category' => 'kakanin', 'price' => 90, 'stock' => 18],
            ['id' => 'kutsinta', 'name' => 'Kutsinta (dozen)', 'category' => 'kakanin', 'price' => 90, 'stock' => 3],
            ['id' => 'sapin', 'name' => 'Sapin-sapin (tray)', 'category' => 'kakanin', 'price' => 380, 'stock' => 6],
            ['id' => 'biko', 'name' => 'Biko (llanera)', 'category' => 'kakanin', 'price' => 320, 'stock' => 7],
            ['id' => 'palitaw', 'name' => 'Palitaw (6 pcs)', 'category' => 'kakanin', 'price' => 70, 'stock' => 15],
            ['id' => 'cassava', 'name' => 'Cassava cake (tray)', 'category' => 'kakanin', 'price' => 350, 'stock' => 4],
            ['id' => 'tray', 'name' => 'Kakanin party tray', 'category' => 'bilao', 'price' => 1200, 'stock' => null],
        ];
    }

    public static function inventory(): array
    {
        $raw = [
            ['Glutinous rice flour', 'kg', [24, 11, 2], 8],
            ['Rice noodles (bihon)', 'kg', [30, 18, 12], 10],
            ['Shrimp', 'kg', [1.5, 6, 4], 3],
            ['Coconut milk', 'L', [22, 6, 14], 8],
            ['Brown sugar', 'kg', [15, 9, 7], 5],
            ['Annatto (atsuete)', 'kg', [3, 2, 1], 1],
            ['Banana leaves', 'pcs', [150, 80, 20], 40],
            ['Bilao (large)', 'pcs', [25, 12, 9], 10],
        ];

        $level = fn ($qty, $min) => $qty <= $min / 2 ? 'danger' : ($qty <= $min ? 'warning' : null);
        $items = array_map(function ($row) use ($level) {
            [$item, $unit, $qty, $min] = $row;
            $levels = array_map(fn ($q) => $level($q, $min), $qty);
            $status = in_array('danger', $levels, true)
                ? ['Critical', 'danger']
                : (in_array('warning', $levels, true) ? ['Reorder soon', 'warning'] : ['OK', 'success']);

            return [
                'item' => $item,
                'unit' => $unit,
                'qty' => $qty,
                'levels' => $levels,
                'reorder' => $min,
                'status' => $status[0],
                'tone' => $status[1],
            ];
        }, $raw);

        return [
            'items' => $items,
            'transfers' => [
                ['item' => 'Glutinous rice flour · 10 kg', 'route' => 'Main Branch → Branch 3', 'status' => 'Awaiting approval', 'tone' => 'warning'],
                ['item' => 'Shrimp · 3 kg', 'route' => 'Branch 2 → Main Branch', 'status' => 'In transit', 'tone' => 'info'],
                ['item' => 'Bilao (large) · 5 pcs', 'route' => 'Main Branch → Branch 3', 'status' => 'Received', 'tone' => 'success'],
            ],
        ];
    }

    public static function palette(): array
    {
        return [
            'steps' => [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950],
            'scales' => [
                [
                    'name' => 'Malabon Green',
                    'note' => 'Base 500 = logo green. Navigation, primary buttons, and headings.',
                    'hex' => ['#EDF1EC', '#D5DFD4', '#ACBFA9', '#809D7B', '#4B7344', '#184C0F', '#14410D', '#10340A', '#0C2608', '#081805', '#050F03'],
                ],
                [
                    'name' => 'Golden Kakanin',
                    'note' => 'Base 500 = logo yellow. Highlights, active states, and totals.',
                    'hex' => ['#FFFAEB', '#FFF3D1', '#FEE8A4', '#FEDB74', '#FDCC3A', '#FDBE02', '#D7A202', '#AC8101', '#7E5F01', '#513D01', '#332600'],
                ],
                [
                    'name' => 'Warm Neutral',
                    'note' => 'Tinted toward coconut cream. Backgrounds, borders, and text.',
                    'hex' => ['#FFFDF7', '#F2F0E9', '#E0DED7', '#C6C3BC', '#A29F98', '#7F7C74', '#646159', '#4E4B42', '#38342C', '#2B261C', '#221E15'],
                ],
            ],
        ];
    }
}
