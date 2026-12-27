<?php

namespace App\View\Composers;

use App\Models\ContactMessage;
use Illuminate\View\View;

/**
 * Supplies sidebar counters to the admin layout.
 */
class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $view->with('adminBadges', [
            'unread_messages' => ContactMessage::unread()->count(),
        ]);
    }
}
