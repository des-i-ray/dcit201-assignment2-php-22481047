<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 2 - Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

function yesNo(bool $b): string { return $b ? 'yes' : 'no'; }

$today = '2026-12-29';

$rice   = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk   = new FoodItem('Fresh Milk 1L', 15.50, 'FD-002', '2026-12-01');
$charger = new ElectronicItem('USB-C Charger 20W', 85.00, 'EL-001', 12);
$phone  = new SmartPhone('Galaxy A15', 2400.00, 'SP-001', 24, 128);

echo "Summaries" . PHP_EOL;
foreach ([$rice, $milk, $charger, $phone] as $p) {
    echo $p->getSummary() . PHP_EOL;
}

echo PHP_EOL . "Expiry check (today is $today)" . PHP_EOL;
echo $rice->getSku() . " expired? " . yesNo($rice->isExpired($today)) . PHP_EOL;
echo $milk->getSku() . " expired? " . yesNo($milk->isExpired($today)) . PHP_EOL;

echo PHP_EOL . "Discount on the phone" . PHP_EOL;
echo "Before: " . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . PHP_EOL;
echo "applyDiscount is declared in: "
    . (new ReflectionMethod($phone, 'applyDiscount'))->getDeclaringClass()->getName() . PHP_EOL;
echo "Short label (uses \$this->name): " . $phone->getShortLabel() . PHP_EOL;

echo PHP_EOL . "Is a SmartPhone a Product?" . PHP_EOL;
echo "\$phone instanceof SmartPhone:     " . yesNo($phone instanceof SmartPhone) . PHP_EOL;
echo "\$phone instanceof ElectronicItem: " . yesNo($phone instanceof ElectronicItem) . PHP_EOL;
echo "\$phone instanceof Product:        " . yesNo($phone instanceof Product) . PHP_EOL;
echo "\$phone instanceof FoodItem:       " . yesNo($phone instanceof FoodItem) . PHP_EOL;
echo "get_parent_class(\$phone):          " . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class(ElectronicItem):  " . get_parent_class(ElectronicItem::class) . PHP_EOL;

$chain = [get_class($phone)];
for ($c = get_parent_class($phone); $c !== false; $c = get_parent_class($c)) {
    $chain[] = $c;
}
echo "Chain: " . implode(' -> ', $chain) . PHP_EOL;