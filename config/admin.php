<?php

/*
|--------------------------------------------------------------------------
| Admin dashboard navigation
|--------------------------------------------------------------------------
| Items whose route does not exist yet are hidden automatically, so the
| sidebar never shows a dead link. "active" is a route-name pattern (or list).
| "badge" names a counter provided by App\View\Composers\AdminLayoutComposer.
*/

return [
    'navigation' => [
        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Projects', 'icon' => 'folder-kanban', 'route' => 'admin.projects.index', 'active' => 'admin.projects.*'],
        ['label' => 'Skills', 'icon' => 'sparkles', 'route' => 'admin.skills.index', 'active' => ['admin.skills.*', 'admin.skill-categories.*']],
        ['label' => 'Experience', 'icon' => 'briefcase', 'route' => 'admin.experiences.index', 'active' => 'admin.experiences.*'],
        ['label' => 'Education', 'icon' => 'graduation-cap', 'route' => 'admin.education.index', 'active' => 'admin.education.*'],
        ['label' => 'About me', 'icon' => 'user', 'route' => 'admin.about.edit', 'active' => 'admin.about.*'],
        ['label' => 'Messages', 'icon' => 'inbox', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*', 'badge' => 'unread_messages'],
        ['label' => 'CV Management', 'icon' => 'file-text', 'route' => 'admin.cv.index', 'active' => 'admin.cv.*'],
        ['label' => 'Settings', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
        ['label' => 'Activity log', 'icon' => 'activity', 'route' => 'admin.activity.index', 'active' => 'admin.activity.*'],
        ['label' => 'Account', 'icon' => 'lock', 'route' => 'admin.account.edit', 'active' => 'admin.account.*'],
    ],
];
