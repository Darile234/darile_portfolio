<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\CvDocument;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Support\SiteContent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $published = Project::published()->count();
        $total = Project::count();

        $stats = [
            ['label' => 'Total projects', 'value' => $total, 'icon' => 'folder-kanban', 'route' => 'admin.projects.index'],
            ['label' => 'Published', 'value' => $published, 'icon' => 'eye', 'route' => 'admin.projects.index', 'query' => ['filter' => 'published']],
            ['label' => 'Drafts', 'value' => $total - $published, 'icon' => 'pencil', 'route' => 'admin.projects.index', 'query' => ['filter' => 'draft']],
            ['label' => 'Technical skills', 'value' => Skill::count(), 'icon' => 'sparkles', 'route' => 'admin.skills.index', 'note' => Skill::visible()->count().' visible'],
            ['label' => 'Messages', 'value' => ContactMessage::count(), 'icon' => 'inbox', 'route' => 'admin.messages.index'],
            ['label' => 'Unread', 'value' => ContactMessage::unread()->count(), 'icon' => 'mail', 'route' => 'admin.messages.index', 'query' => ['filter' => 'unread'], 'highlight' => true],
        ];

        // What is still missing before the website is complete.
        $checklist = [
            ['label' => 'Upload your profile photograph', 'done' => filled(Setting::get('profile_photo')), 'route' => 'admin.about.edit'],
            ['label' => 'Write your About me introduction', 'done' => SiteContent::hasAbout(), 'route' => 'admin.about.edit'],
            ['label' => 'Add your public contact email', 'done' => filled(Setting::get('contact_email')), 'route' => 'admin.settings.edit'],
            ['label' => 'Add your social media links', 'done' => SocialLink::visible()->exists(), 'route' => 'admin.settings.edit'],
            ['label' => 'Publish at least one project', 'done' => $published > 0, 'route' => 'admin.projects.index'],
            ['label' => 'Show your technical skills', 'done' => Skill::visible()->exists(), 'route' => 'admin.skills.index'],
            ['label' => 'Upload your CV (PDF)', 'done' => CvDocument::active()->exists(), 'route' => 'admin.cv.index'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'checklist' => $checklist,
            'activities' => Activity::with('user:id,name')->latest('id')->take(8)->get(),
            'messages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
