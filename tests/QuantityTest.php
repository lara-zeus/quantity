<?php

use LaraZeus\Quantity\Components\Quantity;
use LaraZeus\Quantity\Facades\Quantity as QuantityFacade;
use LaraZeus\Quantity\QuantityServiceProvider;
use LaraZeus\Quantity\Tests\Fixtures\QuantityForm;
use Livewire\Livewire;

it('registers the package service provider and views', function (): void {
    expect(QuantityServiceProvider::$name)->toBe('zeus-quantity')
        ->and(view()->exists('zeus-quantity::quantity'))->toBeTrue();
});

it('exposes the expected facade accessor', function (): void {
    $reflection = new ReflectionMethod(QuantityFacade::class, 'getFacadeAccessor');
    $reflection->setAccessible(true);

    expect($reflection->invoke(null))->toBe('quantity');
});

it('configures default numeric state on the quantity component', function (): void {
    $field = Quantity::make('amount');

    expect($field->isNumeric())->toBeTrue()
        ->and($field->getStep())->toBe('any')
        ->and($field->getHeading())->toBeNull()
        ->and($field->isStacked())->toBeFalse()
        ->and($field->getSteps())->toBe(1);
});

it('supports heading, stacked, and steps methods including closures', function (): void {
    $field = Quantity::make('amount')
        ->heading('Select quantity')
        ->stacked()
        ->steps(fn (): float => 0.5);

    expect($field->getHeading())->toBe('Select quantity')
        ->and($field->isStacked())->toBeTrue()
        ->and($field->getSteps())->toBe(0.5);

    $field->heading(null)->stacked(false)->steps(3);

    expect($field->getHeading())->toBeNull()
        ->and($field->isStacked())->toBeFalse()
        ->and($field->getSteps())->toBe(3);
});

it('renders step="any" by default for numeric quantity inputs', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')->numeric();

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('type="number"')
        ->toContain('step="any"')
        ->not->toContain('min="');
});

it('renders step="any" and min="0.01" when minValue is configured', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->numeric()
        ->minValue(0.01);

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('type="number"')
        ->toContain('step="any"')
        ->toContain('min="0.01"');
});

it('renders max value on the input and alpine state', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->numeric()
        ->maxValue(25);

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('max="25"')
        ->toContain('maxValue: 25,');
});

it('renders an explicit step override instead of any', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->numeric()
        ->step(0.5);

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('type="number"')
        ->toContain('step="0.5"')
        ->not->toContain('step="any"');
});

it('keeps steps independent from the html step attribute', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->numeric()
        ->step(2)
        ->steps(5);

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('step="2"')
        ->toContain('steps: 5,')
        ->not->toContain('step="5"')
        ->not->toContain('step="any"');
});

it('defaults html step to any when only steps is configured', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->numeric()
        ->steps(0.25);

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('step="any"')
        ->toContain('steps: 0.25,')
        ->not->toContain('step="0.25"');
});

it('renders heading, stacked controls, required, disabled, and readonly states', function (): void {
    QuantityForm::$fieldFactory = fn () => Quantity::make('amount')
        ->heading('Units')
        ->stacked()
        ->default(4)
        ->required()
        ->disabled()
        ->readOnly();

    $html = Livewire::test(QuantityForm::class)->html();

    expect($html)
        ->toContain('Units')
        ->toContain('rounded-se-lg')
        ->toContain('required')
        ->toContain('disabled')
        ->toContain('readonly');
});
