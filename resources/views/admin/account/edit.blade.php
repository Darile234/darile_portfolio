<x-layouts.admin title="Account">
    <x-admin.page-header title="Account security" eyebrow="Account" :description="'Signed in as '.auth()->user()->email" />

    <form method="POST" action="{{ route('admin.account.password') }}" class="max-w-xl">
        @csrf @method('PUT')
        <x-admin.form-section title="Change password" description="At least 12 characters with upper and lower case letters, a number and a symbol. Other devices will be signed out.">
            @foreach ([['current_password', 'Current password', 'current-password'], ['password', 'New password', 'new-password'], ['password_confirmation', 'Confirm new password', 'new-password']] as [$field, $label, $auto])
                <div>
                    <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="password" required autocomplete="{{ $auto }}" class="field @if ($errors->password->has($field)) border-danger @endif">
                    @if ($errors->password->has($field))<p class="field-error">{{ $errors->password->first($field) }}</p>@endif
                </div>
            @endforeach
            <button type="submit" class="btn-gold"><i data-lucide="lock" class="size-4"></i> Change password</button>
        </x-admin.form-section>
    </form>
</x-layouts.admin>
