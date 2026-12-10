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
                isDragging = false;
                dragX = 0;
                dragY = 0;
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

                onBadgePointerDown = (index, e) => {
                    if (@js(! $isReorderable) || editingIndex !== null) return;
                    if (e.button !== 0 && e.pointerType === 'mouse') return;
                    if (e.target.closest('button') || e.target.closest('input')) return;

                    const container = e.currentTarget.closest('.fi-fo-tags-input-tags-ctn');
                    if (!container) return;

                    const startX = e.clientX;
                    const startY = e.clientY;
                    const origLeft = e.currentTarget.offsetLeft;
                    const origTop = e.currentTarget.offsetTop;
                    const clickedSpan = e.target.closest('[data-tag-label]');
                    let lastSwapAt = 0;

                    const getDraggedEl = () => container.querySelector('[data-tag-index=\"' + draggedIndex + '\"]');

                    const onMove = (ev) => {
                        const dxRaw = ev.clientX - startX;
                        const dyRaw = ev.clientY - startY;

                        if (!isDragging) {
                            if (Math.hypot(dxRaw, dyRaw) < 5) return;
                            isDragging = true;
                            draggedIndex = index;
                        }

                        const activeEl = getDraggedEl();
                        if (activeEl) {
                            dragX = dxRaw - (activeEl.offsetLeft - origLeft);
                            dragY = dyRaw - (activeEl.offsetTop - origTop);
                        }

                        const now = Date.now();
                        if (now - lastSwapAt < 110) return;

                        const items = Array.from(container.querySelectorAll('[data-tag-index]'));
                        for (const item of items) {
                            const targetIdx = Number(item.getAttribute('data-tag-index'));
                            if (targetIdx === draggedIndex) continue;
                            const r = item.getBoundingClientRect();
                            if (ev.clientX >= r.left && ev.clientX <= r.right && ev.clientY >= r.top && ev.clientY <= r.bottom) {
                                lastSwapAt = now;
                                const next = [...state];
                                const [moved] = next.splice(draggedIndex, 1);
                                next.splice(targetIdx, 0, moved);
                                state = next;
                                draggedIndex = targetIdx;
                                $nextTick(() => {
                                    const updatedEl = getDraggedEl();
                                    if (updatedEl) {
                                        dragX = (ev.clientX - startX) - (updatedEl.offsetLeft - origLeft);
                                        dragY = (ev.clientY - startY) - (updatedEl.offsetTop - origTop);
                                    }
                                });
                                break;
                            }
                        }
                    };

                    const onUp = () => {
                        window.removeEventListener('pointermove', onMove);
                        window.removeEventListener('pointerup', onUp);
                        window.removeEventListener('pointercancel', onUp);

                        const wasDragging = isDragging;
                        isDragging = false;
                        draggedIndex = null;
                        dragX = 0;
                        dragY = 0;

                        if (!wasDragging && clickedSpan) {
                            startEdit(index, state[index], clickedSpan);
                        }
                    };

                    window.addEventListener('pointermove', onMove);
                    window.addEventListener('pointerup', onUp);
                    window.addEventListener('pointercancel', onUp);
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
                        <div class="fi-fo-tags-input-tags-ctn flex w-full flex-wrap gap-1.5 border-t border-t-gray-200 p-2 dark:border-t-white/10 select-none">
                            <template
                                x-for="(tag, index) in state"
                                x-bind:key="`${index}-${tag}`"
                                class="hidden"
                            >
                                <x-filament::badge
                                    :color="$color"
                                    x-bind:data-tag-index="index"
                                    x-on:pointerdown="onBadgePointerDown(index, $event)"
                                    x-bind:style="isDragging && draggedIndex === index
                                        ? `transform: translate3d(${dragX}px, ${dragY}px, 0) scale(1.06); z-index: 30; position: relative;`
                                        : 'transition: transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1);'"
                                    x-bind:class="{
                                        'shadow-lg ring-1 ring-amber-400/60 cursor-grabbing': isDragging && draggedIndex === index,
                                        'cursor-grab': {{ $isReorderable ? 'editingIndex !== index && !isDragging' : 'false' }},
                                    }"
                                    class="touch-none"
                                >
                                    {{ $getTagPrefix() }}

                                    <template x-if="editingIndex === index">
                                        <input
                                            type="text"
                                            data-tag-edit-input
                                            x-model="editingValue"
                                            x-on:pointerdown.stop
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
                                            data-tag-label
                                            x-text="tag"
                                            title="Geser untuk urutkan, klik untuk edit"
                                            class="select-none text-start cursor-grab hover:underline"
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
