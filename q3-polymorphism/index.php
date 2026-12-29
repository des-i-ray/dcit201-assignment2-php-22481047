<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$amount = 200.00;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::from('MTN'), '0241234567'),   // backed enum: from() turns a string into a case
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "=== checkout() for GHS " . number_format($amount, 2) . " ===" . PHP_EOL;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
}

$totalFees = array_sum(array_map(fn (PaymentMethod $m) => $m->getFee($amount), $methods));
echo PHP_EOL . "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "=== Invalid mobile money numbers ===" . PHP_EOL;
foreach (['12345', '1241234567', '024123456a'] as $bad) {
    try {
        new MobileMoney(Network::Telecel, $bad);
        echo "\"$bad\" accepted (this should not happen)" . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "\"$bad\" rejected: " . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "=== Bonus: a new type, with checkout() unchanged ===" . PHP_EOL;
$voucher = new class implements PaymentMethod {
    public function getName(): string { return 'Gift Voucher'; }
    public function getFee(float $amount): float { return 0.0; }
};
echo checkout($voucher, $amount) . PHP_EOL;