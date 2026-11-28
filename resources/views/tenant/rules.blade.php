<x-layouts.portal title="House rules">
    <x-page-heading eyebrow="Community guidelines" title="House rules" copy="Simple guidelines to keep our shared home safe, clean, and peaceful." />
    @include('partials.rules-list', ['rules' => $rules])
</x-layouts.portal>
