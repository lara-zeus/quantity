@php
    $getHeading = $getHeading();
    $getStatePath = $getStatePath();
    $getState = $getState();

    $hasInlineLabel = $hasInlineLabel();
    $extraAlpineAttributes = $getExtraAlpineAttributes();
    $extraAttributeBag = $getExtraAttributeBag();
    $id = $getId();
    $isDisabled = $isDisabled();
    $getMaxValue = $getMaxValue();
    $getMinValue = $getMinValue();
    $getStep = $getStep();
    $getSteps = $getSteps();

    $isPrefixInline = $isPrefixInline();
    $isSuffixInline = $isSuffixInline();
    $prefixActions = $getPrefixActions();
    $prefixIcon = $getPrefixIcon();
    $prefixLabel = $getPrefixLabel();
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

    <div
        {{-- you're more than welocm to refactor this ugly code to use alpine async --}}
        {{--x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('quantity','lara-zeus/quantity') }}"
        x-load
        x-data="quantityPlugin({
            state: '{{ $getStatePath }}',
            maxValue: '{{ $getMaxValue ?? '0' }}',
            minValue: '{{ $getMinValue ?? '0' }}',
            isDecrementAllowed: true,
            isIncrementAllowed: true,
        })"--}}

        x-data="{
            state: $wire.{{ $applyStateBindingModifiers("entangle('{$getStatePath}')") }},
            maxValue: @js($getMaxValue ?? 1000000),
            minValue: {{ $getMinValue ?? 0 }},
            steps: {{ $getSteps ?? 1 }},
            isDecrementAllowed: true,
            isIncrementAllowed: true,
            isDisabled: {{ $isDisabled ? 'true' : 'false' }},
            isLiveDebounced: {{ $isLiveDebounced() ? 'true' : 'false' }},
            liveDebounce: '{{ $getLiveDebounce() ?? '500ms' }}',
            debounceTimeout: null,
            init() {
                this.updateState()
                this.$watch('state', () => this.updateState())
            },
            updateState() {
                let val = Number(this.state || 0)
                this.isIncrementAllowed = !this.isDisabled && val < this.maxValue
                this.isDecrementAllowed = !this.isDisabled && val > this.minValue
            },
            increment() {
                if(this.isIncrementAllowed){
                    this.state = Number(this.state || 0) + this.steps
                    this.commitState()
                }
            },
            decrement() {
                if(this.isDecrementAllowed) {
                    this.state = Number(this.state || 0) - this.steps
                    this.commitState()
                }
            },
            commitState() {
                if (this.isLiveDebounced) {
                    clearTimeout(this.debounceTimeout);
                    this.debounceTimeout = setTimeout(() => {
                        this.$refs.input.value = this.state;
                        this.$refs.input.dispatchEvent(new Event('input', { bubbles: true }));
                    }, parseInt(this.liveDebounce) || 500);
                } else {
                    this.$refs.input.value = this.state;
                    this.$refs.input.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
        }"
    >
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
            :valid="! $errors->has($getStatePath)"
            :attributes="
                \Filament\Support\prepare_inherited_attributes($extraAttributeBag)
                    ->class(['fi-fo-text-input'])
            "
        >
            <div class="w-full flex justify-between items-center gap-x-5">
                <div class="grow">
                    @if($getHeading !== null)
                        <label for="{{ $id }}" class="pt-2 px-2.5 block text-xs text-gray-500 dark:text-gray-400">
                            {{ $getHeading }}
                        </label>
                    @endif

                    <x-filament::input
                        :attributes="
                            \Filament\Support\prepare_inherited_attributes($getExtraInputAttributeBag())
                                ->merge($extraAlpineAttributes, escape: false)
                                ->merge([
                                    'inlinePrefix' => $isPrefixInline && (count($prefixActions) || $prefixIcon || filled($prefixLabel)),
                                    'inlineSuffix' => $isSuffixInline && (count($suffixActions) || $suffixIcon || filled($suffixLabel)),
                                    'class' => 'zeus-quantity',
                                    'disabled' => $isDisabled,
                                    'id' => $id,
                                    'max' => $getMaxValue,
                                    'min' => $getMinValue,
                                    'readonly' => $isReadOnly(),
                                    'required' => $isRequired(),
                                    'step' => $getStep,
                                    'type' => 'number',
                                    'x-ref' => 'input',
                                    'x-on:input' => 'state = $event.target.value',
                                    $applyStateBindingModifiers('wire:model') => $getStatePath,
                                ], escape: false)
                        "
                    />
                </div>

                @if($isStacked())
                    <div class="flex flex-col -gap-y-px divide-y divide-gray-200 border-s border-gray-200 dark:divide-gray-700 dark:border-gray-700 ">
                        <button :disabled="!isIncrementAllowed" @click="increment" type="button" class="w-7 h-8 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-se-lg bg-gray-50 text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                            @svg('heroicon-o-plus', 'flex-shrink-0 w-4 h-4')
                        </button>
                        <button :disabled="!isDecrementAllowed" @click="decrement" type="button" class="w-7 h-8 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-ee-lg bg-gray-50 text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                            @svg('heroicon-o-minus', 'flex-shrink-0 w-4 h-4')
                        </button>
                    </div>
                @else
                    <div class="px-2 flex justify-end items-center gap-x-1.5">
                        <button :disabled="!isDecrementAllowed" @click="decrement" type="button" class="w-6 h-6 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                            @svg('heroicon-o-minus', 'flex-shrink-0 w-3.5 h-3.5')
                        </button>
                        <button :disabled="!isIncrementAllowed" @click="increment" type="button" class="w-6 h-6 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-full border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                            @svg('heroicon-o-plus', 'flex-shrink-0 w-3.5 h-3.5')
                        </button>
                    </div>
                @endif

            </div>
        </x-filament::input.wrapper>

    </div>

    <style>
        /* Chrome, Safari, Edge, Opera */
        input.zeus-quantity::-webkit-outer-spin-button,
        input.zeus-quantity::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

        /* Firefox */
        input[type=number].zeus-quantity {
            -moz-appearance: textfield;
        }
    </style>
</x-dynamic-component>
