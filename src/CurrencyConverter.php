<?php

namespace Omkar\TestingCurrencyConvertor;

class CurrencyConverter
{
    // Exchange rates (base: USD)
    private $rates = [
        'USD' => 1,
        'INR' => 83,      // 1 USD = 83 INR (example)
        'EUR' => 0.93,    // 1 USD = 0.93 EUR
        'GBP' => 0.81,    // 1 USD = 0.81 GBP
        'JPY' => 146.2,   // 1 USD = 146.2 JPY
    ];

    /**
     * Convert amount from one currency to another
     *
     * @param float $amount
     * @param string $from Currency code (e.g., USD)
     * @param string $to Currency code (e.g., INR)
     * @return float
     */
    public function convert(float $amount, string $from, string $to): float
    {
        $from = strtoupper($from);
        $to = strtoupper($to);

        if (!isset($this->rates[$from])) {
            throw new \Exception("Unsupported currency: $from");
        }

        if (!isset($this->rates[$to])) {
            throw new \Exception("Unsupported currency: $to");
        }

        // Convert to USD first, then to target
        $amountInUSD = $amount / $this->rates[$from];
        $convertedAmount = $amountInUSD * $this->rates[$to];

        return round($convertedAmount, 2); // round to 2 decimals
    }

    /**
     * Get supported currencies
     *
     * @return array
     */
    public function getSupportedCurrencies(): array
    {
        return array_keys($this->rates);
    }
}
