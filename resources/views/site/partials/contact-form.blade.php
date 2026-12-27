@if (session('contact_success'))
    <div class="mb-8 flex items-start gap-3 border border-success/30 bg-success/5 px-5 py-4 text-sm text-success" role="status">
        <i data-lucide="check-circle-2" class="mt-0.5 size-5 shrink-0"></i>
        <span>{{ session('contact_success') }}</span>
    </div>
@endif

@if (session('contact_info'))
    <div class="mb-8 flex items-start gap-3 rounded-xl border border-gold/40 bg-gold/5 px-5 py-4 text-sm text-gold-pale" role="status">
        <i data-lucide="info" class="mt-0.5 size-5 shrink-0 text-gold"></i>
        <span>{{ session('contact_info') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-8 flex items-start gap-3 border border-danger/30 bg-danger/5 px-5 py-4 text-sm text-danger" role="alert">
        <i data-lucide="alert-circle" class="mt-0.5 size-5 shrink-0"></i>
        <span>Please check the highlighted fields and try again.</span>
    </div>
@endif

<form method="POST" action="{{ route('contact.store') }}" class="space-y-6" novalidate>
    @csrf
    <input type="hidden" name="form_token" value="{{ \App\Http\Requests\Site\ContactRequest::token() }}">

    {{-- Honeypot: hidden from people, tempting for bots. --}}
    <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
        <label for="website">Leave this field empty</label>
        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        @foreach ([['name', 'Full name', 'text', 'name'], ['email', 'Email address', 'email', 'email']] as [$field, $label, $type, $auto])
            <div>
                <label for="contact-{{ $field }}" class="field-label">{{ $label }} <span class="text-gold" aria-hidden="true">*</span></label>
                <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" required autocomplete="{{ $auto }}"
                       maxlength="{{ $field === 'email' ? 191 : 120 }}"
                       class="field @error($field) border-danger @enderror"
                       @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror>
                @error($field)<p id="contact-{{ $field }}-error" class="field-error">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>

    <div>
        <label for="contact-subject" class="field-label">Subject <span class="text-gold" aria-hidden="true">*</span></label>
        <input id="contact-subject" name="subject" type="text" value="{{ old('subject', Str::limit((string) request()->query('subject', ''), 180, '')) }}" required maxlength="180"
               class="field @error('subject') border-danger @enderror"
               @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
        @error('subject')<p id="contact-subject-error" class="field-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="contact-message" class="field-label">Message <span class="text-gold" aria-hidden="true">*</span></label>
        <textarea id="contact-message" name="message" rows="6" required maxlength="5000"
                  class="field resize-y @error('message') border-danger @enderror"
                  @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
        @error('message')<p id="contact-message-error" class="field-error">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <button type="submit" class="btn-gold w-full sm:w-auto" data-submit-once>
            <i data-lucide="send" class="size-4"></i> Send message
        </button>
        <p class="text-xs text-silver">Your details are used only to reply to you. See the <a href="{{ route('privacy') }}" class="text-gold underline decoration-gold/40 underline-offset-4 hover:decoration-gold">Privacy Policy</a>.</p>
    </div>
</form>
