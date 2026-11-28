<x-layouts.portal title="Announcements">
    <x-page-heading eyebrow="Boarding house updates" title="Announcements" copy="Important notices and updates from the owner." />
    @include('partials.announcement-feed', ['announcements' => $announcements, 'manage' => false])
</x-layouts.portal>
