@php $editing = $announcement->exists; @endphp
<x-layouts.portal :title="$editing ? 'Edit announcement' : 'New announcement'">
    <x-back-link :href="route('owner.announcements.index')" label="Back to announcements" />
    <x-page-heading eyebrow="Boarding house updates" :title="$editing ? 'Edit announcement' : 'New announcement'" copy="All tenants will see this in their portal." />
    <form method="POST" action="{{ $editing ? route('owner.announcements.update', $announcement) : route('owner.announcements.store') }}" class="panel max-w-3xl space-y-5 p-6 sm:p-8">
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-field name="title" label="Title" :value="$announcement->title" placeholder="e.g. Water interruption notice" maxlength="150" />
        <x-field name="body" label="Message" type="textarea" :value="$announcement->body" rows="7" placeholder="Write the details tenants need to know..." />
        <label class="flex items-center gap-2 text-sm font-semibold text-[#55645c]">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned)) class="h-4 w-4 accent-accent"> Pin to the top
        </label>
        <div class="flex gap-3 border-t pt-5">
            <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Post announcement' }}</button>
            <a href="{{ route('owner.announcements.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.portal>
