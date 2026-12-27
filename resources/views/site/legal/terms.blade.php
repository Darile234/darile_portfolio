<x-layouts.site title="Terms & Conditions" description="Terms for using this website.">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Legal',
        'title' => 'Terms &amp; <span class="text-gold">Conditions</span>',
        'intro' => 'Last updated: 27 December 2026',
    ])

    <section class="container-dw section !pt-14">
        <div class="prose-dw max-w-3xl">
            <p>By using this website, the personal portfolio of {{ $site['owner_name'] ?? 'Darile Wilson' }}, you agree to these terms.</p>

            <h2>Purpose of the site</h2>
            <p>This website presents my work, skills and background as a software engineer. Its content is provided for general information and may change at any time.</p>

            <h2>Intellectual property</h2>
            <p>Unless stated otherwise, the text, design, DW logo and photographs on this site belong to me. You may share links to the site, but please do not copy or reuse its content or images without my permission.</p>
            <p>Technology names and logos shown on the site are trademarks of their respective owners and are used only to identify those technologies. Projects shown remain the property of their owners.</p>

            <h2>Acceptable use</h2>
            <p>Please do not misuse the site, for example by sending spam or abusive messages through the contact form, attempting to access the administration area, or trying to disrupt the service.</p>

            <h2>External links</h2>
            <p>The site links to external websites, such as live projects and social profiles. I am not responsible for their content or availability.</p>

            <h2>No warranty</h2>
            <p>The site is provided “as is”. I do my best to keep it accurate and available, but I cannot guarantee that it will always be complete, error-free or uninterrupted.</p>

            <h2>Privacy</h2>
            <p>How the site handles personal information is explained in the <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>

            <h2>Changes and contact</h2>
            <p>These terms may be updated from time to time; the date above shows the latest version. For any question, please use the <a href="{{ route('contact.create') }}">contact page</a>.</p>
        </div>
    </section>
</x-layouts.site>
