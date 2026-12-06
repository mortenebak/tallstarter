<?php

namespace App\Livewire\Concerns;

/**
 * Toast alerts rendered by SweetAlert2 through resources/views/partials/alerts.blade.php.
 */
trait ShowsAlerts
{
    /**
     * Show an alert on the current page.
     */
    protected function alert(string $type, string $message): void
    {
        $this->dispatch('alert', type: $type, message: $message);
    }

    /**
     * Show an alert on the next page, after a redirect.
     */
    protected function flash(string $type, string $message): void
    {
        session()->flash('alert', ['type' => $type, 'message' => $message]);
    }
}
