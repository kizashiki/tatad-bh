@php $editing = $rule->exists; @endphp
<x-layouts.portal :title="$editing ? 'Edit rule' : 'Add rule'">
    <x-back-link :href="route('owner.rules.index')" label="Back to house rules" />
    <x-page-heading eyebrow="Community guidelines" :title="$editing ? 'Edit house rule' : 'Add house rule'" />
    <form method="POST" action="{{ $editing ? route('owner.rules.update', $rule) : route('owner.rules.store') }}" class="panel max-w-3xl space-y-5 p-6 sm:p-8">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-[1fr_140px]">
            <x-field name="title" label="Title" :value="$rule->title" placeholder="e.g. Quiet hours" />
            <x-field name="sort_order" label="Order" type="number" min="0" max="999" :value="$rule->sort_order" hint="Lower shows first." />
        </div>
        <x-field name="body" label="Description" type="textarea" :value="$rule->body" rows="4" />
        <div class="flex gap-3 border-t pt-5">
            <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add rule' }}</button>
            <a href="{{ route('owner.rules.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.portal>
