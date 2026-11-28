<x-layouts.portal title="Announcements">
    <x-page-heading eyebrow="Boarding house updates" title="Announcements" copy="Post notices for all tenants. Pinned posts stay on top.">
        <x-slot:action><a href="{{ route('owner.announcements.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> New announcement</a></x-slot:action>
    </x-page-heading>
    @include('partials.announcement-feed', ['announcements' => $announcements, 'manage' => true])
</x-layouts.portal>
