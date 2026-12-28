<?php
declare(strict_types=1);

// Name: Daniel Ohene Bampo
// Student ID: 22482933
// Question 2: Inheritance

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku)
    {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

     public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->sku,
            $this->price
        );
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Invalid discount percentage.");
        }

        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return strtotime($this->expiryDate) < strtotime($today);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}

// Test program
echo "CAMPUS SHOP PRODUCTS\n\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-10-15");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-20");

$electronic = new ElectronicItem("Laptop", 6500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 4200.00, "SP-001", 12, 256);

echo "Food Items:\n";
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;

echo "\nExpiry Checks:\n";
echo "Rice expired? " . ($food1->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;
echo "Milk expired? " . ($food2->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo "\nElectronic Items:\n";
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "\nApplying 10% discount to smartphone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo "\nInheritance Checks:\n";
echo "SmartPhone is an ElectronicItem: "
    . ($phone instanceof ElectronicItem ? "Yes" : "No") . PHP_EOL;

echo "SmartPhone is a Product: "
    . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;

echo "SmartPhone parent class: " . get_parent_class(SmartPhone::class) . PHP_EOL;
echo "ElectronicItem parent class: " . get_parent_class(ElectronicItem::class) . PHP_EOL;