<x-layouts.site title="Privacy Policy" description="How this website handles the personal information you share through it.">
    @include('site.partials.page-hero', [
        'eyebrow' => 'Legal',
        'title' => 'Privacy <span class="text-gold">Policy</span>',
        'intro' => 'Last updated: 27 December 2026',
    ])

    {{-- Describes only what this site actually does. Review it whenever the site starts collecting anything new. --}}
    <section class="container-dw section !pt-14">
        <div class="prose-dw max-w-3xl">
            <p>This is the personal portfolio website of {{ $site['owner_name'] ?? 'Darile Wilson' }} (“I”, “me”). This policy explains what information the site collects, why, and what you can ask me to do with it.</p>

            <h2>Information you send me</h2>
            <p>When you use the <a href="{{ route('contact.create') }}">contact form</a>, the site stores:</p>
            <ul>
                <li>your name, email address, subject and message;</li>
                <li>the IP address and browser information the message was sent from, kept to detect spam and misuse.</li>
            </ul>
            <p>I use this information only to read and reply to your message. It is never sold, shared with third parties, or used for marketing.</p>

            <h2>Where it is kept</h2>
            <p>Messages are stored in this website’s own database and can only be viewed by me through a password-protected administration area. I keep a message only as long as needed to handle your enquiry, then delete it.</p>

            <h2>Cookies</h2>
            <p>The site uses only the cookies it needs to work securely:</p>
            <ul>
                <li>a <strong>session cookie</strong>, which keeps forms working while you browse;</li>
                <li>a <strong>security token cookie</strong>, which protects forms against cross-site request forgery.</li>
            </ul>
            <p>There are no analytics, advertising or tracking cookies, and no third-party scripts. Fonts and icons are served from this website itself.</p>

            <h2>Links to other websites</h2>
            <p>Links to other sites (for example social networks or the websites of projects I have worked on) are governed by those sites’ own privacy policies.</p>

            <h2>Your choices</h2>
            <p>You can ask me what information I hold about you, or ask me to correct or delete it, by sending a message through the <a href="{{ route('contact.create') }}">contact page</a>.</p>

            <h2>Changes</h2>
            <p>If this policy changes, the updated version will be published on this page with a new date.</p>
        </div>
    </section>
</x-layouts.site>
