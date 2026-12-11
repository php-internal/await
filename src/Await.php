<?php

declare(strict_types=1);

namespace Await;

interface Await
{
    /**
     * Await.
     *
     * Awaits awaited await.
     */
    public function await(Await $await): Await;
}
