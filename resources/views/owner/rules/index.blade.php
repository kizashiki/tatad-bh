<x-layouts.portal title="House rules">
    <x-page-heading eyebrow="Community guidelines" title="House rules" copy="These rules appear on the public website and in the tenant portal.">
        <x-slot:action>
            <a href="{{ route('rules') }}" target="_blank" class="btn btn-secondary">View public page</a>
            <a href="{{ route('owner.rules.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add rule</a>
        </x-slot:action>
    </x-page-heading>
    <div class="panel max-w-5xl">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th class="w-16">Order</th><th>Rule</th><th></th></tr></thead>
                <tbody>
                    @forelse ($rules as $rule)
                        <tr>
                            <td><span class="grid h-8 w-8 place-items-center rounded-full bg-forest text-xs font-bold text-white">{{ $rule->sort_order }}</span></td>
                            <td class="!whitespace-normal"><p class="font-bold text-forest">{{ $rule->title }}</p><p class="mt-1 text-sm text-[#717d75]">{{ $rule->body }}</p></td>
                            <td class="text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('owner.rules.edit', $rule) }}" class="btn btn-ghost btn-sm" title="Edit"><x-icon name="edit" :size="16" /></a>
                                    <form method="POST" action="{{ route('owner.rules.destroy', $rule) }}" data-confirm="Delete the rule “{{ $rule->title }}”?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-[#a84638]" title="Delete"><x-icon name="trash" :size="16" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-sm text-[#78827c]">No rules yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.portal>
