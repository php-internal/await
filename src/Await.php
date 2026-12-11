<?php

declare(strict_types=1);

namespace Await;

/**
 * @template T
 */
interface Await
{
    /**
     * Await.
     *
     * Awaits awaited await.
     *
     * @param Await<T> $await Awaited await.
     * @return Await<T>
     */
    public function await(Await $await): Await;
}
