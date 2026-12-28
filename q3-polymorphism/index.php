<?php
declare(strict_types=1);

// Name: Daniel Ohene Bampo
// Student ID: 22482933
// Question 3: Polymorphism

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits starting with 0."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

// Test program

echo "CHECKOUT PAYMENT METHODS\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ghana Commercial Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "Payment Results:\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Payment Fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo "\nTesting Invalid Mobile Money Number:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}