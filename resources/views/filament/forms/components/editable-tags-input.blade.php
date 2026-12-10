@php
    use Filament\Support\Facades\FilamentView;

    $color = $getColor() ?? 'primary';
    $hasInlineLabel = $hasInlineLabel();
    $id = $getId();
    $isDisabled = $isDisabled();
    $isPrefixInline = $isPrefixInline();
    $isReorderable = (! $isDisabled) && $isReorderable();
    $isSuffixInline = $isSuffixInline();
    $prefixActions = $getPrefixActions();
    $prefixIcon = $getPrefixIcon();
    $prefixLabel = $getPrefixLabel();
    $statePath = $getStatePath();
    $suffixActions = $getSuffixActions();
    $suffixIcon = $getSuffixIcon();
    $suffixLabel = $getSuffixLabel();
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
    :has-inline-label="$hasInlineLabel"
>
    <x-slot
        name="label"
        @class([
            'sm:pt-1.5' => $hasInlineLabel,
        ])
    >
        {{ $getLabel() }}
    </x-slot>

    <x-filament::input.wrapper
        :disabled="$isDisabled"
        :inline-prefix="$isPrefixInline"
        :inline-suffix="$isSuffixInline"
        :prefix="$prefixLabel"
        :prefix-actions="$prefixActions"
        :prefix-icon="$prefixIcon"
        :prefix-icon-color="$getPrefixIconColor()"
        :suffix="$suffixLabel"
        :suffix-actions="$suffixActions"
        :suffix-icon="$suffixIcon"
        :suffix-icon-color="$getSuffixIconColor()"
        :valid="! $errors->has($statePath)"
        :attributes="
            \Filament\Support\prepare_inherited_attributes($attributes)
                ->merge($getExtraAttributes(), escape: false)
                ->class(['fi-fo-tags-input'])
        "
    >
        <div
            @if (FilamentView::hasSpaMode())
                {{-- format-ignore-start --}}x-load="visible || event (ax-modal-opened)"{{-- format-ignore-end --}}
            @else
                x-load
            @endif
            x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('tags-input', 'filament/forms') }}"
            x-data="tagsInputFormComponent({
                        state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$statePath}')") }},
                        splitKeys: @js($getSplitKeys()),
                    })"
            x-init="
                draggedIndex = null;
                dragOverIndex = null;
                editingIndex = null;
                editingValue = '';
                startEdit = (index, tag, el) => {
                    if (@js($isDisabled)) return;
                    editingIndex = index;
                    editingValue = tag;
                    $nextTick(() => {
                        const badge = el.closest('.fi-badge');
                        const inp = badge ? badge.querySelector('[data-tag-edit-input]') : null;
                        if (inp) {
                            inp.focus();
                            inp.select();
                        }
                    });
                };
                saveEdit = (index) => {
                    if (editingIndex !== index) return;
                    const trimmed = (editingValue || '').trim();
                    if (trimmed && Array.isArray(state)) {
                        const duplicate = state.some((t, i) => i !== index && t === trimmed);
                        if (!duplicate) {
                            const next = [...state];
                            next[index] = trimmed;
                            state = next;
                        }
                    }
                    editingIndex = null;
                    editingValue = '';
                };
                cancelEdit = () => {
                    editingIndex = null;
                    editingValue = '';
                };
                dragStart = (index, e) => {
                    if (@js(! $isReorderable) || editingIndex !== null) {
                        e.preventDefault();
                        return;
                    }
                    draggedIndex = index;
                    if (e.dataTransfer) {
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', String(index));
                    }
                };
                dragOver = (index, e) => {
                    if (draggedIndex === null || draggedIndex === index) return;
                    e.preventDefault();
                    if (e.dataTransfer) {
                        e.dataTransfer.dropEffect = 'move';
                    }
                    dragOverIndex = index;
                };
                dropTag = (targetIndex) => {
                    if (draggedIndex === null || draggedIndex === targetIndex || !Array.isArray(state)) {
                        draggedIndex = null;
                        dragOverIndex = null;
                        return;
                    }
                    const next = [...state];
                    const [moved] = next.splice(draggedIndex, 1);
                    next.splice(targetIndex, 0, moved);
                    state = next;
                    draggedIndex = null;
                    dragOverIndex = null;
                };
                dragEnd = () => {
                    draggedIndex = null;
                    dragOverIndex = null;
                };
            "
            {{ $getExtraAlpineAttributeBag() }}
        >
            <x-filament::input
                autocomplete="off"
                :autofocus="$isAutofocused()"
                :disabled="$isDisabled"
                :id="$id"
                :inline-prefix="$isPrefixInline && (count($prefixActions) || $prefixIcon || filled($prefixLabel))"
                :inline-suffix="$isSuffixInline && (count($suffixActions) || $suffixIcon || filled($suffixLabel))"
                :list="$id . '-suggestions'"
                :placeholder="$getPlaceholder()"
                type="text"
                x-bind="input"
                :attributes="\Filament\Support\prepare_inherited_attributes($getExtraInputAttributeBag())"
            />

            <datalist id="{{ $id }}-suggestions">
                @foreach ($getSuggestions() as $suggestion)
                    <template
                        x-bind:key="@js($suggestion)"
                        x-if="! (state?.includes(@js($suggestion)) ?? true)"
                    >
                        <option value="{{ $suggestion }}" />
                    </template>
                @endforeach
            </datalist>

            <div
                @class([
                    '[&_.fi-badge-delete-button]:hidden' => $isDisabled,
                ])
            >
                <div wire:ignore>
                    <template x-cloak x-if="state?.length">
                        <div class="fi-fo-tags-input-tags-ctn flex w-full flex-wrap gap-1.5 border-t border-t-gray-200 p-2 dark:border-t-white/10">
                            <template
                                x-for="(tag, index) in state"
                                x-bind:key="`${index}-${tag}`"
                                class="hidden"
                            >
                                <x-filament::badge
                                    :color="$color"
                                    x-bind:draggable="{{ $isReorderable ? 'editingIndex !== index' : 'false' }}"
                                    x-on:dragstart="dragStart(index, $event)"
                                    x-on:dragover.prevent="dragOver(index, $event)"
                                    x-on:drop.prevent.stop="dropTag(index)"
                                    x-on:dragend="dragEnd()"
                                    x-bind:class="{
                                        'opacity-45 scale-95': draggedIndex === index,
                                        'ring-2 ring-amber-400 scale-105': dragOverIndex === index && draggedIndex !== index,
                                        'cursor-grab active:cursor-grabbing': {{ $isReorderable ? 'editingIndex !== index' : 'false' }},
                                    }"
                                    class="transition-all duration-150"
                                >
                                    @if ($isReorderable)
                                        <svg class="w-3 h-3 opacity-55 shrink-0 -ml-0.5 mr-0.5 pointer-events-none" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                            <circle cx="5" cy="3.5" r="1.25"/><circle cx="11" cy="3.5" r="1.25"/>
                                            <circle cx="5" cy="8" r="1.25"/><circle cx="11" cy="8" r="1.25"/>
                                            <circle cx="5" cy="12.5" r="1.25"/><circle cx="11" cy="12.5" r="1.25"/>
                                        </svg>
                                    @endif

                                    {{ $getTagPrefix() }}

                                    <template x-if="editingIndex === index">
                                        <input
                                            type="text"
                                            data-tag-edit-input
                                            x-model="editingValue"
                                            x-on:mousedown.stop
                                            x-on:click.stop
                                            x-on:keydown.enter.prevent.stop="saveEdit(index)"
                                            x-on:keydown.escape.prevent.stop="cancelEdit()"
                                            x-on:blur="saveEdit(index)"
                                            class="bg-transparent border-0 border-b border-current p-0 text-xs font-medium focus:outline-none focus:ring-0 min-w-[4rem]"
                                            x-bind:style="{ width: Math.max((editingValue || '').length + 1, 4) + 'ch' }"
                                        />
                                    </template>

                                    <template x-if="editingIndex !== index">
                                        <span
                                            x-text="tag"
                                            x-on:click.stop="startEdit(index, tag, $el)"
                                            title="Geser untuk urutkan, klik untuk edit"
                                            class="select-none text-start cursor-text hover:underline"
                                        ></span>
                                    </template>

                                    {{ $getTagSuffix() }}

                                    <x-slot
                                        name="deleteButton"
                                        x-on:click.stop="deleteTag(tag)"
                                    ></x-slot>
                                </x-filament::badge>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </x-filament::input.wrapper>
</x-dynamic-component>
