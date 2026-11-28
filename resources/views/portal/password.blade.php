<x-layouts.portal title="Change password">
    <x-page-heading eyebrow="My account" title="Change password" copy="Use at least 8 characters with letters and numbers." />
    <form method="POST" action="{{ route('password.update') }}" class="panel max-w-xl space-y-5 p-6 sm:p-8">
        @csrf @method('PUT')
        <x-field name="current_password" label="{{ auth()->user()->must_change_password ? 'Temporary password' : 'Current password' }}" type="password" autocomplete="current-password" />
        <x-field name="password" label="New password" type="password" autocomplete="new-password" minlength="8" pattern="(?=.*\p{L})(?=.*\d).{8,}" title="At least 8 characters with letters and numbers" />
        <x-field name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" />
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn btn-primary">Save new password</button>
            <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('tenant.dashboard') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.portal>
