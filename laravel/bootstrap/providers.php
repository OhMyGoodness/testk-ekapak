<?php

use App\Packages\Customer\Providers\CustomerServiceProvider;
use App\Packages\Export\Providers\ExportServiceProvider;
use App\Packages\Order\Providers\OrderServiceProvider;
use App\Packages\Product\Providers\ProductServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    ProductServiceProvider::class,
    CustomerServiceProvider::class,
    OrderServiceProvider::class,
    ExportServiceProvider::class,
];
