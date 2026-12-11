<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\payment;

class Qris extends Payment {
    public function pay()
{       return "bayar via Qris";
}
}