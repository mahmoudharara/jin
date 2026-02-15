<?php

namespace App\Observers;

use App\StoreItemTransactions;

class StoreItemTransactionsObserver
{
    /**
     * Handle the store item transactions "created" event.
     *
     * @param  \App\StoreItemTransactions  $storeItemTransactions
     * @return void
     */
    public function created(StoreItemTransactions $storeItemTransactions)
    {
  dd(StoreItemTransactions);
    }

    /**
     * Handle the store item transactions "updated" event.
     *
     * @param  \App\StoreItemTransactions  $storeItemTransactions
     * @return void
     */
    public function updated(StoreItemTransactions $storeItemTransactions)
    {
        //
    }

    /**
     * Handle the store item transactions "deleted" event.
     *
     * @param  \App\StoreItemTransactions  $storeItemTransactions
     * @return void
     */
    public function deleted(StoreItemTransactions $storeItemTransactions)
    {
        //
    }

    /**
     * Handle the store item transactions "restored" event.
     *
     * @param  \App\StoreItemTransactions  $storeItemTransactions
     * @return void
     */
    public function restored(StoreItemTransactions $storeItemTransactions)
    {
        //
    }

    /**
     * Handle the store item transactions "force deleted" event.
     *
     * @param  \App\StoreItemTransactions  $storeItemTransactions
     * @return void
     */
    public function forceDeleted(StoreItemTransactions $storeItemTransactions)
    {
        //
    }
}
